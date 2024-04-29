<?php

namespace App\Livewire;

use App\Models\FinalBlogPosts;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Blog extends Component
{

    #[Computed]
    public function finalBlogPosts() {
        $latestPosts = FinalBlogPosts::orderBy('created_at', 'desc')->take(2)->get();

        return $latestPosts;
    }

    public function render()
    {
        return view('livewire.blog');
    }
}
