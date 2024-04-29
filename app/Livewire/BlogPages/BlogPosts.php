<?php

namespace App\Livewire\BlogPages;

use App\Models\FinalBlogPosts;
use App\Models\HomeCompanyContactInfo;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class BlogPosts extends Component
{
    use WithPagination;

    public $id;

    #[Computed]
    public function homeCompanyContact() {
        $contact = HomeCompanyContactInfo::first();
        return $contact;
    }

    #[Computed]
    public function blogPosts() {
        $posts = FinalBlogPosts::paginate(10);
        return $posts;
    }

    #[Computed]
    public function finalBlogPostItem() {
        $item = FinalBlogPosts::findOrFail($this->id);
        return $item;
    }

    public function deletePost($id) {
        $this->id = $id;
        $this->finalBlogPostItem()->delete();
    }

    public function render()
    {
        return view('livewire.blog-pages.blog-posts')->layout('components.layouts.blog-app');
    }
}
