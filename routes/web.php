<?php

use App\Livewire\BlogPages\BlogPageDashboard;
use App\Livewire\BlogPages\BlogPosts;
use App\Livewire\BlogPages\CreateBlogCategory;
use App\Livewire\BlogPages\CreatePosts;
use App\Livewire\BlogPages\TrendingPosts;
use App\Livewire\BlogPages\UpdateBlogPage;
use App\Livewire\BlogPages\UpdateBlogPosts;
use App\Livewire\BlogPages\UpdateFinalBlogPosts;
use App\Livewire\BlogPageUpdate;
use App\Livewire\CreateItem;
use App\Livewire\NewsInsightsPage;
use App\Livewire\Pages\AboutusPage;
use App\Livewire\Pages\BlogPage;
use App\Livewire\Pages\CommunityPage;
use App\Livewire\Pages\ContactusPage;
use App\Livewire\Pages\CreateBlogPage;
use App\Livewire\Pages\HomePage;
use App\Livewire\Pages\OurServicesPage;
use App\Livewire\Pages\OurTeamPage;
use App\Livewire\Pages\Partaners;
use App\Livewire\Pages\ViewBlogPost;
use App\Livewire\SolutionsPage;
use App\Livewire\ToolsAndResourcesPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('page@home');
Route::get('/aboutus', AboutusPage::class)->name('page@aboutus');
Route::get('/ourteam', OurTeamPage::class)->name('page@ourteam');
Route::get('/partners&associates', Partaners::class)->name('page@partaners');
Route::get('/ourservices', OurServicesPage::class)->name('page@ourServices');
Route::get('/community', CommunityPage::class)->name('page@community');
Route::get('/contactus', ContactusPage::class)->name('page@contactus');
Route::get('/blog', BlogPage::class)->name('page@blog');
Route::get('/viewBlogposts/{id?}', ViewBlogPost::class)->name('page@viewBlogPosts');
Route::get('/solutions', SolutionsPage::class)->name('page@solution');
Route::get('/news_insights', NewsInsightsPage::class)->name('page@newsInsights');
Route::get('/tools_&_resources', ToolsAndResourcesPage::class)->name('page@toolsAndResources');

// blog
Route::get('/trendingPosts', BlogPageDashboard::class)->name('page@trendingPosts');
Route::get('/createCategories', CreateBlogCategory::class)->name('page@createCategories');
Route::get('/blogPosts', BlogPosts::class)->name('page@blogposts');
Route::get('/createPosts', CreatePosts::class)->name('page@createPosts');
Route::get('/updatePosts/{id?}', UpdateBlogPage::class)->name('page@updatePosts');
Route::get('/updateBlog/{id?}', UpdateFinalBlogPosts::class)->name('page@finalBlogPostsUpdate');
Route::get('/webmail', function () {
    return redirect()->away('http://184.168.106.44/');
});
// Route::middleware([
//     'auth:sanctum',
//     config('jetstream.auth_session'),
//     'verified',
// ])->group(function () {
//     Route::get('/', function () {
//         return view('livewire.pages.home-page');
//     })->name('dashboard');
// });
