<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServicesController;


// Pagine base
Route::get('/', [PageController::class, 'home'])->name('principale');
Route::get('/chi-siamo', [PageController::class, 'about'])->name('bio');


// Destinazioni
Route::get('/destinazioni', [ServicesController::class, 'index']);
// ->name('destinazioni');

Route::get('/destinazioni/{slug}', [ServicesController::class, 'show']);
// ->name('destinazione.dettaglio');
    
Route::get('/contatti', [PageController::class, 'contact'])->name('contatti');
// ->name('contatti');
