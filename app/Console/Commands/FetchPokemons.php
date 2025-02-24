<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Pokemon;
use App\Models\Ability;
use App\Models\Type;
use App\Models\PokemonStat;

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

        $imageUrl = $pokemonDetails['sprites']['front_default'];

        $pokemon = Pokemon::updateOrCreate(
            ['name' => $pokemonDetails['name']],
            [
                'weight' => $pokemonDetails['weight'],
                'height' => $pokemonDetails['height'],
                'image' => $imageUrl,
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
            \DB::table('poke_type')->updateOrInsert(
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

        $this->info("Stored: " . $pokemonDetails['name']);
    }

}