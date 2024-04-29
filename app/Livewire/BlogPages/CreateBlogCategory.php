<?php

namespace App\Livewire\BlogPages;

use App\Livewire\SuccessAlert;
use App\Models\BlogCategory;
use App\Models\HomeCompanyContactInfo;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class CreateBlogCategory extends Component
{
    use WithPagination;

    #[Validate('required')]
    public $category = '';
    public $updateModalStatus = false;
    public $id;
    public $updateCategory = '';

    #[Computed]
    public function homeCompanyContact()
    {
        $companyContact = HomeCompanyContactInfo::first();
        return $companyContact;
    }

    #[Computed]
    public function categories() {
        $category = BlogCategory::paginate(10);
        return $category;
    }

    #[Computed]
    public function categoryItem() {
        $item = BlogCategory::findOrFail($this->id);
        return $item;
    }

    public function createCategory() {
        $this->validate();
        BlogCategory::create([
            'category_name' => $this->category
        ]);

        $this->reset('category');
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function updateModal($id) {
        $this->updateModalStatus = true;
        $this->id = $id;
        $this->updateCategory = $this->categoryItem()->category_name;
    }

    public function closeUpdateModal() {
        $this->updateModalStatus = false;
    }

    public function updateBlogCategory() {
        $this->categoryItem()->update([
            'category_name' => $this->updateCategory
        ]);

        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function deleteCategory($id) {
        $this->id = $id;
        $this->categoryItem()->delete();
    }


    public function render()
    {
        return view('livewire.blog-pages.create-blog-category')->layout('components.layouts.blog-app');
    }
}
