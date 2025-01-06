<?php

namespace App\Livewire;

use App\Models\NewInsight;


use App\Livewire\SuccessAlert;
use App\Models\ContactForm;
use App\Models\Contactus;
use App\Models\HomeCompanyContactInfo;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class NewsInsightsPage extends Component
{
    use WithFileUploads;

    public $newinsightsMainImageUpdateStatus = false;
    public $createImages;

    #[Computed]
    public function newinsights()
    {
        return NewInsight::first();
    }

    public function choosePhoto()
    {
        $this->validate([
            'createImages' => 'image|max:2048', // Max 2MB
        ]);
    }

    public function updateImageModal()
    {
        $this->newinsightsMainImageUpdateStatus = true;
    }

    public function closeUpdateImageModal()
    {
        $this->newinsightsMainImageUpdateStatus = false;
    }

    public function updateImage()
    {
        $this->validate([
            // 'createImages' => 'required|image|max:2048', 
            'createImages' => 'required|image|mimes:jpg,jpeg,png|max:2048', 
        ]);

        $newPhoto = $this->createImages;
        $oldPhoto = $this->newinsights()?->main_image_path;
        $imagePath = 'newinsightsImages';

        if ($newPhoto) {
            $path = $newPhoto->store($imagePath, 'public');
            $this->newinsights()->update(['main_image_path' => $path]);

            // Delete old photo
            if ($oldPhoto && \Illuminate\Support\Facades\Storage::disk('public')->exists($oldPhoto)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPhoto);
            }
        }

        $this->reset('createImages');
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
        $this->closeUpdateImageModal();
    }
    public function render()
    {
        return view('livewire.news-insights-page')->layout('components.layouts.app');
    }

  

}
