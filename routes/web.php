<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PokemonController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PromotionController;

// Public Routes
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/load-more-pokemons', [HomeController::class, 'loadMore'])->name('load.more.pokemons');

// Pokémon Routes
Route::prefix('pokemons')->group(function () {
    Route::get('/', [PokemonController::class, 'index'])->name('pokemons.index');
    Route::get('/{id}', [PokemonController::class, 'show'])->name('pokemon.show');
    Route::get('/search-pokemons', [PokemonController::class, 'search']);
    Route::get('/stats-pokemons/{id}', [PokemonController::class, 'stats']);
});

// Cart Routes
Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/update/{id}', [CartController::class, 'updateCart'])->name('cart.update');
    Route::post('/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
});

// Checkout Routes
Route::middleware('auth')->prefix('checkout')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/process', [CheckoutController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/order/{orderId}/receipt', [OrderController::class, 'showOrderSuccess'])
        ->name('checkout.success')
        ->where('orderId', '[0-9]+'); // Ensure orderId is numeric
});

// User Routes
Route::middleware('auth')->group(function () {
    Route::get('/my-pokemon', [UserController::class, 'myPokemon'])->name('user.pokemon');
    Route::delete('/my-pokemon/{id}', [UserController::class, 'deletePokemon'])->name('user.pokemon.delete');
});

// Review Routes
Route::middleware('auth')->group(function () {
    Route::post('/pokemon/{pokemon}/reviews', [ReviewController::class, 'storeFromPokemonPage'])
        ->name('pokemon.review.store');
    Route::put('/pokemon/{pokemon}/reviews/{review}', [ReviewController::class, 'updateFromPokemonPage'])
        ->name('pokemon.review.update');
    Route::delete('/pokemon/{pokemon}/reviews/{review}', [ReviewController::class, 'destroyFromPokemonPage'])
        ->name('pokemon.review.destroy');
});

// Profile Routes
Route::middleware('auth')->prefix('profile')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/destroy', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Promotion Routes
Route::middleware('auth')->group(function () {
    Route::post('/cart/apply-promo', [CartController::class, 'applyPromo'])->name('cart.apply-promo');
    Route::post('/promotions/collect/{code}', [PromotionController::class, 'collectPromotionCode'])
        ->name('promotions.collect');
    Route::post('/cart/clear-promo', [CartController::class, 'clearPromo'])->name('cart.clear-promo');
});

// Order Routes
Route::middleware('auth')->prefix('orders')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/{id}/download', [OrderController::class, 'download'])->name('orders.download');
});

// Authentication Routes
require __DIR__ . '/auth.php';