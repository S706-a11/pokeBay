<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PokeBay')</title> <!-- Dynamic title -->
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body class="bg-gray-900 text-white">

    <!-- Navbar -->
    @include('layouts.navigation') <!-- Extracted Navbar -->

    <!-- Main Content -->
    <main>
        @yield('content') <!-- Dynamic content section -->
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 py-8">
        <div class="container mx-auto text-center">
            <p>&copy; {{ date('Y') }} PokeBay. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>