<?php

namespace App\Livewire\BlogPages;

use App\Livewire\SuccessAlert;
use App\Models\BlogCategory;
use App\Models\BlogPosts;
use App\Models\FinalBlogPosts;
use App\Models\HomeCompanyContactInfo;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class UpdateBlogPage extends Component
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
    public function blogPostsItem()
    {
        $items = BlogPosts::findOrFail($this->id);
        return $items;
    }

    public function UpdateDraft()
    {
        // dd($this->description);
        $this->validate();

        $newPhoto = $this->photo;
        $oldPhoto = $this->blogPostsItem()->posts_image_path;
        $imagePath = 'blogPostsImage';
        $acceptModal = $this->blogPostsItem();
        $columnName = 'posts_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->blogPostsItem()->update([
            'title' => $this->title,
            'category_id' => $this->categoryId,
            'description' => $this->description,
        ]);

        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function save() {
        FinalBlogPosts::create([
            'posts_image_path' => $this->blogPostsItem()->posts_image_path,
            'title' => $this->blogPostsItem()->title,
            'category_id' => $this->blogPostsItem()->category_id,
            'description' => $this->blogPostsItem()->description,
        ]);

        $this->blogPostsItem()->delete();
        return redirect()->route('page@blogposts');
    }

    public function mount($id)
    {
        $this->id = $id;
        $this->title = $this->blogPostsItem()->title;
        $this->categoryId = $this->blogPostsItem()->category_id;
        $this->description = $this->blogPostsItem()->description;
    }

    public function render()
    {
        return view('livewire.blog-pages.update-blog-page')->layout('components.layouts.blog-app');
    }
}
