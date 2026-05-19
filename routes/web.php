<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicVerificationController;
use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductCertificationController;
use App\Http\Controllers\Admin\ArtisanController;
use App\Http\Controllers\Artisan\DashboardController as ArtisanDashboardController;
use App\Http\Controllers\Artisan\ProductController as ArtisanProductController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\OrderController;
use App\Http\Controllers\ClientCartController;
use App\Http\Controllers\ClientOrderController;

// Route::middleware(['auth'])->prefix('cliente')->name('client.')->group(function () {

//     Route::get('/dashboard', function () {
//         return view('client.dashboard');
//     })->name('dashboard');

//     Route::get('/carrito', [ClientCartController::class, 'index'])->name('cart');

//     Route::get('/pedidos', [ClientOrderController::class, 'index'])->name('orders');

// });

Route::get('/', function () {
    return view('welcome');
});

Route::get('/catalogo', [PublicCatalogController::class, 'index'])
    ->name('public.catalog');

Route::get('/productos/{product}', [PublicCatalogController::class, 'show'])
    ->name('public.products.show');

Route::get('/verificar/{code}', [PublicVerificationController::class, 'show'])
    ->name('public.verify');

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'artesano') {
        return redirect()->route('artisan.dashboard');
    }

    if ($user->role === 'comprador') {
        return redirect()->route('client.dashboard');
    }

    return redirect('/');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Rutas del administrador
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');

Route::get('/admin/productos-pendientes', [ProductCertificationController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.products.pending');

Route::post('/admin/productos/{product}/certificar', [ProductCertificationController::class, 'certify'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.products.certify');

Route::get('/admin/artesanos/crear', [ArtisanController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.artisans.create');

Route::post('/admin/artesanos', [ArtisanController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.artisans.store');

/*
|--------------------------------------------------------------------------
| Rutas del artesano
|--------------------------------------------------------------------------
*/

Route::get('/artesano/dashboard', [ArtisanDashboardController::class, 'index'])
    ->middleware(['auth', 'role:artesano'])
    ->name('artisan.dashboard');

Route::get('/artesano/productos/crear', [ArtisanProductController::class, 'create'])
    ->middleware(['auth', 'role:artesano'])
    ->name('artisan.products.create');

Route::post('/artesano/productos', [ArtisanProductController::class, 'store'])
    ->middleware(['auth', 'role:artesano'])
    ->name('artisan.products.store');

/*
|--------------------------------------------------------------------------
| Rutas del cliente / comprador
|--------------------------------------------------------------------------
*/

Route::get('/cliente/dashboard', [ClientDashboardController::class, 'index'])
    ->middleware(['auth', 'role:comprador'])
    ->name('client.dashboard');

Route::get('/cliente/carrito', [CartController::class, 'index'])
    ->middleware(['auth', 'role:comprador'])
    ->name('client.cart.index');

Route::post('/cliente/carrito/agregar/{product}', [CartController::class, 'store'])
    ->middleware(['auth', 'role:comprador'])
    ->name('client.cart.store');

Route::patch('/cliente/carrito/{cartItem}', [CartController::class, 'update'])
    ->middleware(['auth', 'role:comprador'])
    ->name('client.cart.update');

Route::delete('/cliente/carrito/{cartItem}', [CartController::class, 'destroy'])
    ->middleware(['auth', 'role:comprador'])
    ->name('client.cart.destroy');

Route::get('/cliente/pedidos', [OrderController::class, 'index'])
    ->middleware(['auth', 'role:comprador'])
    ->name('client.orders.index');

Route::post('/cliente/pedidos/generar', [OrderController::class, 'store'])
    ->middleware(['auth', 'role:comprador'])
    ->name('client.orders.store');

/*
|--------------------------------------------------------------------------
| Perfil de usuario Breeze
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';