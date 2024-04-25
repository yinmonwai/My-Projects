<?php

namespace App\Livewire\BlogPages;

use App\Models\HomeCompanyContactInfo;
use Livewire\Attributes\Computed;
use Livewire\Component;

class BlogPageDashboard extends Component
{

    #[Computed]
    public function homeCompanyContact()
    {
        $companyContact = HomeCompanyContactInfo::first();
        return $companyContact;
    }
    public function render()
    {
        return view('livewire.blog-pages.blog-page-dashboard')->layout('components.layouts.blog-app');
    }
}
