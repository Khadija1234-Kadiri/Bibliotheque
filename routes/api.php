<?php

use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController; 

/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum'); */

/*
| Aucune route API pour l'instant : l'application fonctionne avec des vues Blade
| (voir routes/web.php). Si une API devient nécessaire, installez Sanctum
| (php artisan install:api) et protégez les routes avec ->middleware('auth:sanctum').
*/

Route::get('/user', function (Request $request) {
    return $request->user();
});

// Vos routes d'API pour la bibliothèque
Route::get('/books', [BookController::class, 'index']);
Route::post('/books', [BookController::class, 'store']);
Route::get('/books/{book}', [BookController::class, 'show']); // <--- Pour afficher un seul livre
Route::put('/books/{book}', [BookController::class, 'update']); // <--- Pour modifier
Route::delete('/books/{book}', [BookController::class, 'destroy']);
