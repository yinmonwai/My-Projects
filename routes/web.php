<?php

use App\Livewire\Pages\HomePage;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('livewire.pages.home-page');
// });

Route::get('/', HomePage::class)->name('page@home');
