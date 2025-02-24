<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Pokemon;
use App\Models\Ability;
use App\Models\Type;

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

        $this->info("Stored: " . $pokemonDetails['name']);
    }

}