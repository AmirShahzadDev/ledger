<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::get('/terms', function () {
    return Inertia::render('terms');
})->name('terms');

Route::get('/privacy', function () {
    return Inertia::render('privacy');
})->name('privacy');

Route::get('/contact', function () {
    return Inertia::render('contact');
})->name('contact');

Route::get('/about', function () {
    return Inertia::render('about');
})->name('about');

Route::get('/features', function () {
    return Inertia::render('features');
})->name('features');

Route::get('/pricing', function () {
    return Inertia::render('pricing');
})->name('pricing');

Route::post('/contact', function () {
    // TODO: Implement contact form handling
    return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon.');
})->name('contact.send');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    Route::get('teams', [UserController::class, 'showTeams'])->name('show.teams');
    Route::get('teams/modern', [UserController::class, 'showModernTeams'])->name('teams.modern');
    Route::post('teams', [UserController::class, 'storeTeam'])->name('store.team');
    Route::patch('teams/{id}', [UserController::class, 'updateTeam'])->name('update.team');
    Route::delete('teams/{id}', [UserController::class, 'deleteTeam'])->name('delete.team');
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
