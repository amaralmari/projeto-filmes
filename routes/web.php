<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('filmes.index');
});

Route::prefix('filmes')->group(function () {
    Route::get('/', [FilmeController::class, 'index'])->name('filmes.index');
    Route::get('/cadastrar', [FilmeController::class, 'create'])->name('filmes.create');
    Route::post('/', [FilmeController::class, 'store'])->name('filmes.store');
});