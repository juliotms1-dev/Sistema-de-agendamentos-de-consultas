<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ConsultaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});


Route::get('/vizualizar', function () {
    return view('vizualizar');
})->name('home');

// Route::get('/admin', function () {
//     return view('admin/dashboard');
// });

Route::get('/admin', [AdminController::class, 'index']);

Route::resource('consultas', ConsultaController::class);
