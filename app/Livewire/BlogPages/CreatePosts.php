<?php

namespace App\Livewire\BlogPages;

use Livewire\Component;
use App\Models\BlogPosts;
use App\Models\BlogCategory;
use App\Livewire\SuccessAlert;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use App\Models\HomeCompanyContactInfo;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class CreatePosts extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $description;
    #[Validate('required')]
    public $title = '';
    public $message = '';
    #[Validate('required')]
    public $categoryId;
    #[Validate('required')]
    public $photo;
    public $id;

    #[Computed]
    public function homeCompanyContact()
    {
        $companyContact = HomeCompanyContactInfo::first();
        return $companyContact;
    }

    #[Computed]
    public function categories()
    {
        $categories = BlogCategory::get();
        return $categories;
    }

    #[Computed]
    public function blogPosts()
    {
        $posts = BlogPosts::paginate(10);
        return $posts;
    }

    #[Computed]
    public function blogPostItem() {
        $item = BlogPosts::findOrFail($this->id);
        return $item;
    }

    public function saveDraft()
    {
        $this->validate();

        if (isset($this->photo)) {
            $hashName = uniqid() . $this->photo->hashName();
            $this->photo->storeAs('public/blogPostsImage', $hashName);
        }

        if ($this->description && $this->title) {
            BlogPosts::create([
                'posts_image_path' => 'blogPostsImage/' . $hashName,
                'title' => $this->title,
                'description' => $this->description,
                'category_id' => $this->categoryId
            ]);

            $this->reset('title', 'description', 'categoryId');
            $this->dispatch('createSuccess')->to(SuccessAlert::class);
        } else {
            $this->message = 'The description field is required.';
        }
    }

    public function passId($id) {
        $this->dispatch('passingId')->to(UpdateBlogPosts::class);
    }


    public function deletePost($id) {
        $this->id = $id;
        $this->blogPostItem()->delete();
    }

    public function render()
    {
        return view('livewire.blog-pages.create-posts')->layout('components.layouts.blog-app');
    }
}
