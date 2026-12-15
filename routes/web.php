<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\ApprovisionnementController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::resource('fournisseurs', FournisseurController::class);

Route::resource('approvisionnements', ApprovisionnementController::class);