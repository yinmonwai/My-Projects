<?php

namespace App\Livewire\Pages;

use App\Livewire\SuccessAlert;
use App\Models\Blog;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class BlogPage extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $blogUpdateImageStatus = false;
    public $createImages;
    public $updateAboutusIntroStatus = false;
    public $aboutusDesc = '';

    #[Computed]
    public function blog() {
        $blog = Blog::first();
        return $blog;
    }

    public function updateMainImageModal() {
        $this->blogUpdateImageStatus = true;
    }

    public function closeUpdateMainImageModal() {
        $this->blogUpdateImageStatus = false;
    }

    public function choosePhoto() {}

    public function updateImage() {
        $newPhoto = $this->createImages;
        $oldPhoto = $this->blog()->main_image_path;
        $imagePath = 'blogImages';
        $acceptModal = $this->blog();
        $columnName = 'main_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function aboutusIntroModal() {
        $this->updateAboutusIntroStatus = true;
        $this->aboutusDesc = $this->blog()->aboutus_description;
    }

    public function closeAboutusIntroModal() {
        $this->updateAboutusIntroStatus = false;
    }

    public function updateAboutus() {
        $this->blog()->update([
            'aboutus_description' => $this->aboutusDesc
        ]);
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function render()
    {
        return view('livewire.pages.blog-page');
    }
}
