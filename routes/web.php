<?php

use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::get('/events/search', [AdminEventController::class, 'search'])->name('events.search');
// Routes d'authentification (accessibles uniquement aux invités)
Route::middleware('guest')->group(function () {
   // Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
// Route de déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Routes protégées
Route::get('/dashboard', [RegistrationController::class, 'index'])->name('admin.dashboard');

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');

    // Mes inscriptions
    Route::get('/my-registrations', [RegistrationController::class, 'index'])->name('registrations.index');
    // S'inscrire à un événement
    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('registrations.store');
    // Se désinscrire d'un événement
    Route::delete('/events/{event}/unregister', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});
// Routes admin
Route::middleware([AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {

    // Gestion des événements
    Route::resource('events', AdminEventController::class);

    // Gestion des catégories
    Route::resource('categories', CategoryController::class);

});
