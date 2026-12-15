
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\ApprovisionnementController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Routes fournisseurs
Route::resource('fournisseurs', FournisseurController::class);

// Routes approvisionnements
Route::resource('approvisionnements', ApprovisionnementController::class);
