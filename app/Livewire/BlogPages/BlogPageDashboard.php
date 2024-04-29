<?php

namespace App\Livewire\BlogPages;

use App\Models\FinalBlogPosts;
use App\Models\HomeCompanyContactInfo;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class BlogPageDashboard extends Component
{
    use WithPagination;

    #[Computed]
    public function homeCompanyContact()
    {
        $companyContact = HomeCompanyContactInfo::first();
        return $companyContact;
    }

    #[Computed]
    public function trendingPosts() {
        $maxView = FinalBlogPosts::max('view');
        $trendingPosts = FinalBlogPosts::orderBy('created_at', 'desc')->whereBetween('view', [max(1, $maxView - 5), $maxView])->paginate(10);
        return $trendingPosts;
    }

    public function render()
    {
        return view('livewire.blog-pages.blog-page-dashboard')->layout('components.layouts.blog-app');
    }
}
