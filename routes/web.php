<?php

use App\Livewire\Pages\AboutusPage;
use App\Livewire\Pages\HomePage;
use App\Livewire\Pages\OurTeamPage;
use App\Livewire\Pages\Partaners;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('page@home');
Route::get('/aboutus', AboutusPage::class)->name('page@aboutus');
Route::get('/ourteam', OurTeamPage::class)->name('page@ourteam');
Route::get('/partners&associates', Partaners::class)->name('page@partaners');
