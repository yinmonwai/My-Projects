<?php

namespace App\Livewire\BlogPages;

use Livewire\Component;
use App\Models\BlogPosts;
use App\Models\BlogCategory;
use Livewire\WithFileUploads;
use App\Livewire\SuccessAlert;
use App\Models\FinalBlogPosts;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use App\Models\HomeCompanyContactInfo;
use App\UpdateImage;

class UpdateFinalBlogPosts extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $message = '';
    public $id;
    public $photo;
    #[Validate('required')]
    public $title = '';
    #[Validate('required')]
    public $categoryId;
    public $description = '';

    #[Computed]
    public function homeCompanyContact()
    {
        $contact = HomeCompanyContactInfo::first();
        return $contact;
    }

    #[Computed]
    public function categories()
    {
        $categories = BlogCategory::get();
        return $categories;
    }

    #[Computed]
    public function finalBlogPostsItem()
    {
        $items = FinalBlogPosts::findOrFail($this->id);
        return $items;
    }

    public function UpdateDraft()
    {
        // dd($this->description);
        $this->validate();

        $newPhoto = $this->photo;
        $oldPhoto = $this->finalBlogPostsItem()->posts_image_path;
        $imagePath = 'blogPostsImage';
        $acceptModal = $this->finalBlogPostsItem();
        $columnName = 'posts_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->finalBlogPostsItem()->update([
            'title' => $this->title,
            'category_id' => $this->categoryId,
            'description' => $this->description,
        ]);

        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function save()
    {
        FinalBlogPosts::create([
            'posts_image_path' => $this->finalBlogPostsItem()->posts_image_path,
            'title' => $this->finalBlogPostsItem()->title,
            'category_id' => $this->finalBlogPostsItem()->category_id,
            'description' => $this->finalBlogPostsItem()->description,
        ]);

        $this->finalBlogPostsItem()->delete();
    }

    public function mount($id)
    {
        $this->id = $id;
        $this->title = $this->finalBlogPostsItem()->title;
        $this->categoryId = $this->finalBlogPostsItem()->category_id;
        $this->description = $this->finalBlogPostsItem()->description;
    }

    public function render()
    {
        return view('livewire.blog-pages.update-final-blog-posts')->layout('components.layouts.blog-app');
    }
}
