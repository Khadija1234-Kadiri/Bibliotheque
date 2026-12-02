<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
 /* use App\Http\Controllers\Admin\BookController as AdminBookController; */
use Illuminate\Support\Facades\Route;

// ---------- Public (sans compte) ----------
Route::get('/', [BookController::class, 'index'])->name('books.index');
Route::get('/livres/{book}', [BookController::class, 'show'])->name('books.show');

// Authentification (Breeze)
require __DIR__ . '/auth.php';

// ---------- Compte requis ----------
Route::middleware('auth')->group(function () {
    // Breeze redirige vers "dashboard" après connexion
    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('books.index');
    })->name('dashboard');
    Route::get('/livres/{book}/lire', [BookController::class, 'read'])
    ->name('books.read');
    Route::get('/livres/{book}/telecharger', [BookController::class, 'download'])->name('books.download');

    Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/mot-de-passe', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------- Administration ("auth" + "admin") ----------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
   /* Route::resource('/books', AdminBookController::class); */

    // Lien « Livres » du menu : la liste des livres est sur le tableau de bord
    Route::get('/livres', fn () => redirect()->route('admin.dashboard'))->name('books.index');
    Route::get('/livres/creer', [BookController::class, 'create'])->name('books.create');
    Route::post('/livres', [BookController::class, 'store'])->name('books.store');
    Route::get('/livres/{book}/modifier', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/livres/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/livres/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    Route::get('/utilisateurs', [DashboardController::class, 'users'])->name('users.index');
    Route::patch('/utilisateurs/{user}/role',[DashboardController::class, 'updateRole'])->name('users.role.update');
    Route::delete('/utilisateurs/{user}', [DashboardController::class, 'destroyUser'])->name('users.destroy');

    Route::get('/messages', [DashboardController::class, 'messages'])->name('messages.index');
    Route::patch('/messages/{message}/lu', [DashboardController::class, 'markRead'])->name('messages.read');
    Route::post('/messages/{message}/repondre', [DashboardController::class, 'reply'])->name('messages.reply');
});
