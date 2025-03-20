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

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/load-more-pokemons', [HomeController::class, 'loadMore'])->name('load.more.pokemons');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
});



// pokemons Routes
Route::get('/pokemons', [PokemonController::class, 'index'])->name('pokemons.index');
Route::get('/pokemon/{id}', [PokemonController::class, 'show'])->name('pokemon.show');
Route::get('/search-pokemons', [PokemonController::class, 'search']);
Route::get('/stats-pokemons/{id}', [PokemonController::class, 'stats']);

// Cart Routes
Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');

Route::middleware('auth')->group(function () {
    // Display the checkout page
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

    // Process the checkout
    Route::post('/checkout/process', [CheckoutController::class, 'processCheckout'])->name('checkout.process');

    // Display the order receipt (success page)
    Route::get('/order/{orderId}/receipt', [OrderController::class, 'showOrderSuccess'])
        ->name('checkout.success')
        ->where('orderId', '[0-9]+'); // Ensure orderId is numeric
});


// User Routes
Route::get('/my-pokemon', [UserController::class, 'myPokemon'])->name('user.pokemon');
Route::delete('/my-pokemon/{id}', [UserController::class, 'deletePokemon'])->name('user.pokemon.delete');

// Pokemon Review routes
Route::post('/pokemon/{pokemon}/reviews', [ReviewController::class, 'storeFromPokemonPage'])
    ->name('pokemon.review.store')
    ->middleware('auth');

Route::put('/pokemon/{pokemon}/reviews/{review}', [ReviewController::class, 'updateFromPokemonPage'])
    ->name('pokemon.review.update')
    ->middleware('auth');

Route::delete('/pokemon/{pokemon}/reviews/{review}', [ReviewController::class, 'destroyFromPokemonPage'])
    ->name('pokemon.review.destroy')
    ->middleware('auth');

// User profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// Promotion Routes
Route::middleware('auth')->group(function () {
    Route::post('/cart/apply-promo', [CartController::class, 'applyPromo'])->name('cart.apply-promo');

    Route::post('/promotions/collect/{code}', [PromotionController::class, 'collectPromotionCode'])
        ->name('promotions.collect');
    Route::post('/cart/clear-promo', [CartController::class, 'clearPromo'])->name('cart.clear-promo');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/download', [OrderController::class, 'download'])->name('orders.download');
});



require __DIR__ . '/auth.php';
