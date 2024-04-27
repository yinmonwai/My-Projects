<?php

namespace App\Livewire\BlogPages;

use Livewire\Component;
use App\Models\BlogPosts;
use App\Models\BlogCategory;
use App\Livewire\SuccessAlert;
use App\Livewire\UpdateBlogPosts;
use App\Models\FinalBlogPosts;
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
    public $blogPostsUpdateStatus = false;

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
        $posts = BlogPosts::paginate(5);
        return $posts;
    }

    #[Computed]
    public function blogPostItem()
    {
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

        BlogPosts::create([
            'posts_image_path' => 'blogPostsImage/' . $hashName,
            'title' => $this->title,
            'description' => $this->description,
            'category_id' => $this->categoryId
        ]);

        $this->reset('title', 'categoryId', 'photo');
        $this->description = '';
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function deletePost($id) {
        $this->id = $id;
        $this->blogPostItem()->delete();
    }

    public function save($id)
    {
        $this->id = $id;
        FinalBlogPosts::create([
            'posts_image_path' => $this->blogPostItem()->posts_image_path,
            'title' => $this->blogPostItem()->title,
            'category_id' => $this->blogPostItem()->category_id,
            'description' => $this->blogPostItem()->description,
        ]);

        $this->blogPostItem()->delete();
    }

    public function render()
    {
        return view('livewire.blog-pages.create-posts')->layout('components.layouts.blog-app');
    }
}
