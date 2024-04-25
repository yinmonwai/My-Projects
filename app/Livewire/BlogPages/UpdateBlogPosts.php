<?php

namespace App\Livewire\BlogPages;

use Livewire\Attributes\On;
use Livewire\Component;

class UpdateBlogPosts extends Component
{

    #[On('passingId')]
    public function receivedId()
    {
        dd('hey');
    }
    public function mount() {

    }

    public function render()
    {
        return view('livewire.blog-pages.update-blog-posts');
    }
}
