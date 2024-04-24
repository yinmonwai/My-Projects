<?php

use App\Livewire\Pages\AboutusPage;
use App\Livewire\Pages\CommunityPage;
use App\Livewire\Pages\ContactusPage;
use App\Livewire\Pages\HomePage;
use App\Livewire\Pages\OurServicesPage;
use App\Livewire\Pages\OurTeamPage;
use App\Livewire\Pages\Partaners;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('page@home');
Route::get('/aboutus', AboutusPage::class)->name('page@aboutus');
Route::get('/ourteam', OurTeamPage::class)->name('page@ourteam');
Route::get('/partners&associates', Partaners::class)->name('page@partaners');
Route::get('/ourservices', OurServicesPage::class)->name('page@ourServices');
Route::get('/community', CommunityPage::class)->name('page@community');
Route::get('/contactus', ContactusPage::class)->name('page@contactus');
