<?php

namespace App\Livewire\Pages;

use App\Models\FinalBlogPosts;
use GuzzleHttp\Psr7\Request;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ViewBlogPost extends Component
{
    public $id;

    #[Computed]
    public function post() {
        $post = FinalBlogPosts::findOrFail($this->id);
        return $post;
    }

    public  function mount($id) {
        $this->id = $id;
    }

    public function render()
    {
        return view('livewire.pages.view-blog-post')->layout('components.layouts.app');
    }
}
