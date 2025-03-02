<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - PokéBay</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-r from-yellow-300 to-orange-500 font-comic text-black">
    <!-- Header -->
    <header class="bg-gradient-to-r from-red-700 to-yellow-500 p-5 border-b-4 border-black shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('pokemons.index') }}"
                class="bg-gradient-to-r from-yellow-500 to-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-yellow-600 hover:to-red-700 transition-transform hover:scale-105">
                <i class="fas fa-arrow-left"></i> Back to Pokémon List
            </a>
            <h1 class="text-5xl text-white font-bold drop-shadow-lg">Order Success</h1>
        </div>
    </header>

    <!-- Success Message -->
    <main class="container mx-auto p-6 text-center">
        <h2 class="text-3xl font-bold text-green-700">Thank you for your order!</h2>
        <p class="text-lg mt-4">Your order has been placed successfully.</p>
        <a href="{{ route('pokemons.index') }}"
            class="bg-gradient-to-r from-green-600 to-blue-500 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-green-700 hover:to-blue-600 transition-transform hover:scale-105 mt-6 inline-block">
            Continue Shopping
        </a>
    </main>

    <!-- Footer -->
    <footer class="text-center p-5 bg-black text-white mt-10">
        <p class="text-lg font-bold">Gotta Buy 'Em All! | <a href="https://pokeapi.co/" target="_blank"
                class="text-yellow-400 hover:underline">PokéAPI</a></p>
    </footer>
</body>

</html>