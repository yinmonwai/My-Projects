<?php

use App\Livewire\Pages\HomePage;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/home', HomePage::class)->name('page@home');
