<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FirebaseTokenController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmsGatewayWebhookController;

Route::middleware('guest')->group(function () {
    Route::get('/', [DashboardController::class, 'home'])->name('home');
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
    Route::get('/forgot-password', [LoginController::class, 'forgot'])->name('password.forgot');
    Route::post('/forgot-password', [LoginController::class, 'forgotSend'])->name('password.forgot.send');
});

Route::post('/sms-gateway/incoming', [SmsGatewayWebhookController::class, 'receive'])
    ->name('sms-gateway.incoming');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::post('/firebase/token', [FirebaseTokenController::class, 'store'])
        ->name('firebase.token');

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // Users
    Route::get('/users/trash', [UserController::class, 'trash'])->name('users.trash');
    Route::patch('/users/{user}/restore', [UserController::class, 'restore'])
        ->withTrashed()->name('users.restore');
    Route::delete('/users/{user}/force-destroy', [UserController::class, 'forceDestroy'])
        ->withTrashed()->name('users.forceDestroy');
    Route::patch('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])
        ->name('users.toggleActive');
    Route::resource('users', UserController::class);

    // Roles
    Route::resource('roles', RoleController::class);
    Route::put('/roles/{role}/permissions', [RoleController::class, 'syncPermissions'])
        ->name('roles.permissionsSync');
});
