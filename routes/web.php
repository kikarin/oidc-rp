<?php

use App\Http\Controllers\Auth\LocalLoginController;
use App\Http\Controllers\OidcController;
use App\Http\Controllers\SimrsController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('home');
})->name('login');

// Login biasa (email + password) milik SIMRS
Route::post('/login', [LocalLoginController::class, 'store'])
    ->middleware('guest')
    ->name('login.store');

// Login wajah via SSO Portal Face Login (OIDC)
Route::get('/login/oidc', [OidcController::class, 'initiate'])->name('oidc.initiate');
Route::get('/login/oidc/callback', [OidcController::class, 'callback'])->name('oidc.callback');
Route::post('/logout', [OidcController::class, 'logout'])->name('logout');
Route::post('/logout/oidc', [OidcController::class, 'logout'])->name('oidc.logout');

Route::get('/login/portal', function () {
    $query = request()->getQueryString();

    return redirect('/login/oidc'.($query ? '?'.$query : ''));
});
Route::get('/login/portal/callback', function () {
    $query = request()->getQueryString();

    return redirect('/login/oidc/callback'.($query ? '?'.$query : ''));
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [SimrsController::class, 'dashboard'])->name('dashboard');
    Route::get('/m/{slug}', [SimrsController::class, 'menu'])->where('slug', '[a-z0-9-]+')->name('menu');

    Route::middleware(EnsureSuperAdmin::class)->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
    });
});
