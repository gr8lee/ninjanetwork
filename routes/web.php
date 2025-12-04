<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NinjaController;


Route::get('/', function () {
    return view('welcome');
});

 Route::get('/about', function() {
    return view('about');
 });



Route::get('/contact', function(){
    return view('contact');
});


Route::get('/ninja',[NinjaController::class, 'index'] )->name('ninja.index');
   


Route::get('/ninja/create', [NinjaController::class, 'create'] )->name('ninja.create');

Route::get('/ninja/{id}', [NinjaController::class, 'show'])->name('ninja.show');
Route::post('/ninja', [NinjaController::class, 'store'])->name('ninja.store');

Route::delete('/ninja/{id}', [NinjaController::class, 'destroy'])->name('ninja.destroy');