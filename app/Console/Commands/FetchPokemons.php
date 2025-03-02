<?php

namespace App\Console\Commands;
use Illuminate\Support\Facades\Storage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Pokemon;
use App\Models\Ability;
use App\Models\Type;
use App\Models\PokemonStat;
use App\Models\SpecialPokemon;
use Illuminate\Support\Facades\DB;


class FetchPokemons extends Command
{
    protected $signature = 'fetch:pokemons';
    protected $description = 'Fetch all Pokémon from PokéAPI and store them in the database';

    public function handle()
    {
        $this->info("Fetching all Pokémon...");

        $nextUrl = "https://pokeapi.co/api/v2/pokemon?limit=100"; // Start with first page

        while ($nextUrl) {
            $response = Http::get($nextUrl);

            if ($response->failed()) {
                $this->error("Failed to fetch Pokémon data.");
                return;
            }

            $data = $response->json();
            $pokemons = $data['results'];
            $nextUrl = $data['next']; // Get next page URL

            foreach ($pokemons as $pokemonData) {
                $this->fetchAndStorePokemon($pokemonData['url']);
            }
        }

        $this->info("All Pokémon fetched and stored!");
    }

    private function fetchAndStorePokemon($pokemonUrl)
    {
        $pokemonDetails = Http::get($pokemonUrl)->json();

        $speciesUrl = $pokemonDetails['species']['url'];
        // Fetch species data to check legendary/mythical status
        $speciesDetails = Http::get($speciesUrl)->json();

        $isLegendary = $speciesDetails['is_legendary'];
        $isMythical = $speciesDetails['is_mythical'];


        $imageUrl = $pokemonDetails['sprites']['front_default'];

        $pokemonName = strtolower($pokemonDetails['name']); // Normalize name
        $pokemonId = $pokemonDetails['id'];

        $spriteUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/$pokemonId.gif";

        // ✅ Download and Store Locally
        $localSpritePath = null;
        $spriteResponse = Http::get($spriteUrl);

        if ($spriteResponse->successful()) {
            $spriteFileName = "sprites/$pokemonName.gif";
            Storage::put("public/$spriteFileName", $spriteResponse->body());
            $localSpritePath = "storage/$spriteFileName";
        }


        // for Ditto, we need to check if it's a Ditto
        $isDitto = strtolower($pokemonDetails['name']) === 'ditto';
        // Check if the current Pokémon is a Mega or Gigantamax form
        $isMegaForm = strpos($pokemonDetails['name'], '-mega') !== false;
        $isGigantamaxForm = strpos($pokemonDetails['name'], '-gmax') !== false;

        // Check for Gigantamax and Mega Evolution forms
        $hasGigantamax = false;
        $hasMegaEvolution = false;

        foreach ($speciesDetails['varieties'] as $variety) {
            $varietyName = $variety['pokemon']['name'];

            if (strpos($varietyName, '-gmax') !== false) {
                $hasGigantamax = true;
            }

            if (strpos($varietyName, '-mega') !== false) {
                $hasMegaEvolution = true;
            }
        }


        // Only mark the base form as having Mega or Gigantamax if the special forms exist
        if (!$isMegaForm && !$isGigantamaxForm) {
            // This is the base form
            // No need to reassign $hasMegaEvolution or $hasGigantamax; they are already set correctly
        } else {
            // This is a special form (Mega or Gigantamax), so the base form should not be marked
            $hasMegaEvolution = false;
            $hasGigantamax = false;
        }


        // Generate a reasonable price
        $basePrice = 10.00; // Base price for any Pokémon
        $statTotal = array_sum(array_column($pokemonDetails['stats'], 'base_stat'));

        // Base price calculation based on stats
        $price = $basePrice + ($statTotal * 0.2); // Adjust multiplier as needed

        // Default quantity based on stats
        $quantityAvailable = ($statTotal > 500) ? rand(5, 20) : rand(50, 100);

        // Adjustments for special Pokémon
        if ($isLegendary || $isMythical) {
            $price *= 6;
            $quantityAvailable = rand(1, 3);
        } elseif ($isMegaForm) {
            $price *= 4;
            $quantityAvailable = rand(2, 5);
        } elseif ($isGigantamaxForm) {
            $price *= 3.5;
            $quantityAvailable = rand(2, 5);
        }

        // Additional adjustment for higher evolution stages
        if ($pokemonDetails['order'] > 150) {
            $price *= 1.75;
        }

        // Special case for Ditto
        if ($isDitto) {
            $price = 999999;
            $quantityAvailable = 1;
        }


        $pokemon = Pokemon::updateOrCreate(
            ['name' => $pokemonDetails['name']],
            [
                'weight' => $pokemonDetails['weight'] / 10,
                'height' => $pokemonDetails['height'] / 10,
                'image' => $imageUrl,
                'price' => $price,
                'quantity_available' => $quantityAvailable,
                'local_sprite' => $localSpritePath,
            ]
        );

        SpecialPokemon::updateOrCreate(
            ['pokemon_id' => $pokemon->id], // Use 'pokemon_id' as the unique identifier
            [
                'is_legendary' => $isLegendary,
                'is_mythical' => $isMythical,
                'has_gigantamax' => $hasGigantamax,
                'has_mega_evolution' => $hasMegaEvolution,
            ]
        );

        // Fetch and store types
        $typeIds = [];
        foreach ($pokemonDetails['types'] as $typeData) {
            $type = Type::updateOrCreate(['name' => $typeData['type']['name']]);
            $typeIds[] = $type->id;
        }

        // Ensure we have up to 2 types
        $firstTypeId = $typeIds[0] ?? null;
        $secondTypeId = $typeIds[1] ?? null;

        // Update or insert into `poke_type` table
        if ($firstTypeId) {
            DB::table('poke_type')->updateOrInsert(
                ['pokemon_id' => $pokemon->id],
                [
                    'first_type_id' => $firstTypeId,
                    'second_type_id' => $secondTypeId,
                ]
            );
        }




        // Fetch and store stats
        $stats = [
            'hp' => 0,
            'attack' => 0,
            'defense' => 0,
            'special_attack' => 0,
            'special_defense' => 0,
            'speed' => 0
        ];

        foreach ($pokemonDetails['stats'] as $statData) {
            $statName = $statData['stat']['name'];
            $statValue = $statData['base_stat'];

            switch ($statName) {
                case 'hp':
                    $stats['hp'] = $statValue;
                    break;
                case 'attack':
                    $stats['attack'] = $statValue;
                    break;
                case 'defense':
                    $stats['defense'] = $statValue;
                    break;
                case 'special-attack':
                    $stats['special_attack'] = $statValue;
                    break;
                case 'special-defense':
                    $stats['special_defense'] = $statValue;
                    break;
                case 'speed':
                    $stats['speed'] = $statValue;
                    break;
            }
        }

        // Insert or update stats
        PokemonStat::updateOrCreate(
            ['pokemon_id' => $pokemon->id],
            $stats
        );

        // Fetch and store abilities
        foreach ($pokemonDetails['abilities'] as $abilityData) {
            $abilityName = $abilityData['ability']['name'];
            $ability = Ability::updateOrCreate(['name' => $abilityName]);

            // Attach ability to Pokémon
            $pokemon->abilities()->syncWithoutDetaching([$ability->id]);
        }

        $this->info("Stored: " . $pokemonDetails['name']);
    }

}