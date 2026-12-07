<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\AdminSlideController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\TrackOrderController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

// --- ROUTES PUBLIQUES ---
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/produits', [StorefrontController::class, 'products'])->name('products.index');
Route::get('/produit/{product:slug}', [StorefrontController::class, 'show'])->name('products.show');

// --- SUIVI DE COMMANDE ---
Route::get('/suivi-commande', [TrackOrderController::class, 'index'])->name('track.index');
Route::post('/suivi-commande', [TrackOrderController::class, 'submit'])->name('track.submit');

// --- PANIER ---
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/panier/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/panier/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

// --- FAVORIS ---
Route::get('/favoris', [WishlistController::class, 'index'])->name('wishlist.index')->middleware('auth');
Route::post('/favoris/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle')->middleware('auth');

// --- MON COMPTE ---
Route::get('/mon-compte', [AccountController::class, 'index'])->name('account.index')->middleware('auth');
Route::post('/mon-compte/password', [AccountController::class, 'updatePassword'])->name('account.password')->middleware('auth');

// --- COMMANDE ---
Route::get('/commande', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/commande', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/commande/succes/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

// --- ADMINISTRATION ---
Route::prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/connexion', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/connexion', [AdminAuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::post('/deconnexion', [AdminAuthController::class, 'destroy'])
        ->middleware('auth')
        ->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        
        // --- DASHBOARD ---
        Route::get('/', [AdminController::class, 'index'])->name('dashboard')->middleware('permission:view_dashboard');
        Route::get('/securite-logs', [AdminController::class, 'logs'])->name('logs')->middleware('permission:view_logs');
        
        // --- PRODUITS ---
        Route::get('/produits', [AdminProductController::class, 'index'])->name('products.index')->middleware('permission:view_products');
        Route::get('/produits/creation', [AdminProductController::class, 'create'])->name('products.create')->middleware('permission:create_products');
        Route::post('/produits', [AdminProductController::class, 'store'])->name('products.store')->middleware('permission:create_products');
        Route::get('/produits/{product}/modification', [AdminProductController::class, 'edit'])->name('products.edit')->middleware('permission:edit_products');
        Route::put('/produits/{product}', [AdminProductController::class, 'update'])->name('products.update')->middleware('permission:edit_products');
        Route::delete('/produits/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy')->middleware('permission:delete_products');
        
        // --- CATÉGORIES ---
        Route::resource('categories', AdminCategoryController::class)->middleware('permission:manage_settings');
        
        // --- COMMANDES ---
        Route::get('/commandes', [AdminOrderController::class, 'index'])->name('orders.index')->middleware('permission:view_orders');
        Route::patch('/commandes/{order}', [AdminOrderController::class, 'update'])->name('orders.update')->middleware('permission:edit_orders');

        // --- CLIENTS ---
        Route::get('/clients', [AdminCustomerController::class, 'index'])->name('customers.index')->middleware('permission:view_customers');
        Route::patch('/clients/{user}/role', [AdminCustomerController::class, 'updateRole'])->name('customers.updateRole')->middleware('permission:manage_settings');

        // --- RÔLES ---
        Route::resource('roles', AdminRoleController::class)
            ->except(['show'])
            ->middleware('permission:manage_settings');

        // --- CARROUSEL (SLIDES) SANS LA MÉTHODE SHOW ---
        Route::resource('slides', AdminSlideController::class)->except(['show'])->middleware('permission:manage_settings');

        // --- PARAMÈTRES ---
        Route::get('/parametres', [AdminController::class, 'settings'])->name('settings')->middleware('permission:manage_settings');
        Route::post('/parametres', [AdminController::class, 'updateSettings'])->name('settings.update')->middleware('permission:manage_settings');
    });
});