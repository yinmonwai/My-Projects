<?php

use App\Livewire\BlogPages\BlogPageDashboard;
use App\Livewire\BlogPages\CreateBlogCategory;
use App\Livewire\BlogPages\CreatePosts;
use App\Livewire\BlogPages\UpdateBlogPosts;
use App\Livewire\Pages\AboutusPage;
use App\Livewire\Pages\BlogPage;
use App\Livewire\Pages\CommunityPage;
use App\Livewire\Pages\ContactusPage;
use App\Livewire\Pages\CreateBlogPage;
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
Route::get('/blog', BlogPage::class)->name('page@blog');
Route::get('/createblog', BlogPageDashboard::class)->name('page@blogDasahboard');

// blog
Route::get('/createCategories', CreateBlogCategory::class)->name('page@createCategories');
Route::get('/createPosts', CreatePosts::class)->name('page@createPosts');
Route::get('/updatePosts', UpdateBlogPosts::class)->name('page@updatePosts');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
