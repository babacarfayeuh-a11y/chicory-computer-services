<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientServiceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Route;

// Pages publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produits', [HomeController::class, 'products'])->name('products.index');
Route::get('/produits/{product:slug}', [HomeController::class, 'showProduct'])->name('products.show');
Route::post('/messages', [ClientServiceController::class, 'storeMessage'])->name('messages.store');

// Authentification
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.post');
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.post');
    Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Espace client & services (connexion obligatoire avant commande / réparation / réclamation)
Route::middleware(['auth', 'not_blocked'])->group(function () {
    Route::get('/mon-espace', [ClientServiceController::class, 'dashboard'])->name('client.dashboard');

    Route::get('/commander/{product:slug}', [ClientServiceController::class, 'orderForm'])->name('orders.create');
    Route::post('/commander', [ClientServiceController::class, 'storeOrder'])->name('orders.store');

    Route::get('/reparations', [ClientServiceController::class, 'repairForm'])->name('repairs.create');
    Route::post('/reparations', [ClientServiceController::class, 'storeRepair'])->name('repairs.store');

    Route::get('/reclamation-garantie', [ClientServiceController::class, 'warrantyForm'])->name('warranties.create');
    Route::post('/reclamation-garantie', [ClientServiceController::class, 'storeWarranty'])->name('warranties.store');

    Route::post('/notifications/{notification}/read', [ClientServiceController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [ClientServiceController::class, 'markAllNotificationsRead'])->name('notifications.readAll');
});

// Espace Administration (Admin & Super Admin)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,super_admin'])
    ->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/visiteurs', [AdminController::class, 'visitors'])->name('visitors');
        Route::get('/utilisateurs', [AdminController::class, 'users'])->name('users');
        Route::patch('/utilisateurs/{user}/toggle-block', [AdminController::class, 'toggleBlockUser'])->name('users.toggleBlock');

        Route::get('/commandes', [AdminController::class, 'orders'])->name('orders');
        Route::patch('/commandes/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');

        Route::get('/reparations', [AdminController::class, 'repairs'])->name('repairs');
        Route::patch('/reparations/{repair}/status', [AdminController::class, 'updateRepairStatus'])->name('repairs.status');

        Route::get('/reclamations', [AdminController::class, 'warranties'])->name('warranties');
        Route::patch('/reclamations/{claim}/status', [AdminController::class, 'updateWarrantyStatus'])->name('warranties.status');

        Route::get('/produits', [AdminController::class, 'products'])->name('products');
        Route::post('/produits', [AdminController::class, 'storeProduct'])->name('products.store');
        Route::put('/produits/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
        Route::delete('/produits/{product}', [AdminController::class, 'destroyProduct'])->name('products.destroy');

        Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
        Route::post('/messages/{clientMessage}/reply', [AdminController::class, 'replyMessage'])->name('messages.reply');
    });

// Espace Super Admin (contrôle total)
Route::prefix('super-admin')
    ->name('super-admin.')
    ->middleware(['auth', 'role:super_admin'])
    ->group(function () {
        Route::get('/', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/admins', [SuperAdminController::class, 'admins'])->name('admins');
        Route::post('/admins', [SuperAdminController::class, 'storeAdmin'])->name('admins.store');
        Route::patch('/utilisateurs/{user}/role', [SuperAdminController::class, 'updateUserRole'])->name('users.role');
        Route::get('/parametres', [SuperAdminController::class, 'settings'])->name('settings');
        Route::put('/parametres', [SuperAdminController::class, 'updateSettings'])->name('settings.update');
    });
