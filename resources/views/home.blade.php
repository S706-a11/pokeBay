<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokeBay</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-900 text-white">
    <!-- Navbar -->
    <nav class="bg-gray-800 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a class="text-2xl font-bold">PokeBay</a>
            <div class="space-x-4">
                <a href="{{ route('pokemons.index') }}" class="hover:text-gray-400">Pokemons</a>
                <a href="{{ route('cart.index') }}" class="hover:text-gray-400">Cart</a>
                <a href="{{ route('reviews.index') }}" class="hover:text-gray-400">Reviews</a>
                @auth
                    <a href="{{ route('profile.index') }}" class="hover:text-gray-400">Profile</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-gray-400">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-gray-400">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gray-900 py-20">
        <div class="container mx-auto text-center">
            <h1 class="text-5xl font-bold mb-4">Welcome to PokeBay</h1>
            <p class="text-xl mb-8">The ultimate Pokémon marketplace.</p>
            <a href="{{ route('pokemons.index') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg">Explore Pokemons</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="bg-gray-800 py-16">
        <div class="container mx-auto">
            <h2 class="text-3xl font-bold text-center mb-12">Features</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <h3 class="text-2xl font-bold mb-4">Buy Pokémon</h3>
                    <p>Find and purchase your favorite Pokémon.</p>
                </div>
                <div class="text-center">
                    <h3 class="text-2xl font-bold mb-4">Sell Pokémon</h3>
                    <p>List your Pokémon for sale and earn rewards.</p>
                </div>
                <div class="text-center">
                    <h3 class="text-2xl font-bold mb-4">Trade Pokémon</h3>
                    <p>Trade Pokémon with other trainers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 py-8">
        <div class="container mx-auto text-center">
            <p>&copy; 2023 PokeBay. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>