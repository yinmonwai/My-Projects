<?php

namespace App\Livewire\Pages;

use App\Livewire\SuccessAlert;
use App\Models\OurServices;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class OurServicesPage extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $ourServiceMainImageStatus = false;
    public $createImages;
    public $updateOurServicesIntroStatus = false;
    public $introImages;
    public $ourServicesTitle = '';
    public $ourServicesDesc = '';
    public $services1Status = false;
    public $services2Status = false;
    public $services3Status = false;
    public $title1 = '';
    public $des1 = '';
    public $title2 = '';
    public $des2 = '';
    public $title3 = '';
    public $des3 = '';

    #[Computed]
    public function ourServices()
    {
        $ourServices = OurServices::first();
        return $ourServices;
    }

    public function updateMainImageModal()
    {
        $this->ourServiceMainImageStatus = true;
    }

    public function closeUpdateMainImageModal()
    {
        $this->ourServiceMainImageStatus = false;
    }

    public function choosePhoto()
    {
    }

    public function updateImage()
    {
        $newPhoto = $this->createImages;
        $oldPhoto = $this->ourServices()->main_image_path;
        $imagePath = 'ourServicesImages';
        $acceptModal = $this->ourServices();
        $columnName = 'main_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->reset('createImages');

        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function updateOurServicesIntroModal()
    {
        $this->updateOurServicesIntroStatus = true;
        $this->ourServicesTitle = $this->ourServices()->our_services_title;
        $this->ourServicesDesc = $this->ourServices()->our_services_description;
    }

    public function closeUpdateOurServicesIntroModal()
    {
        $this->updateOurServicesIntroStatus = false;
    }

    public function updateOurServicesIntro()
    {
        $newPhoto = $this->introImages;
        $oldPhoto = $this->ourServices()->intro_image_path;
        $imagePath = 'ourServicesImages';
        $acceptModal = $this->ourServices();
        $columnName = 'intro_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->ourServices()->update([
            'our_services_title' => $this->ourServicesTitle,
            'our_services_description' => $this->ourServicesDesc,
        ]);
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function services1Modal()
    {
        $this->services1Status = true;
        $this->title1 = $this->ourServices()->title_1;
        $this->des1 = $this->ourServices()->description_1;
    }

    public function closeServices1Modal()
    {
        $this->services1Status = false;
    }

    public function services1Save()
    {
        $this->ourServices()->update([
            'title_1' => $this->title1,
            'description_1' => $this->des1,
        ]);

        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function services2Modal()
    {
        $this->services2Status = true;
        $this->title2 = $this->ourServices()->title_2;
        $this->des2 = $this->ourServices()->description_2;
    }

    public function closeServices2Modal()
    {
        $this->services2Status = false;
    }

    public function services2Save()
    {
        $this->ourServices()->update([
            'title_3' => $this->title3,
            'description_3' => $this->des3,
        ]);

        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function services3Modal()
    {
        $this->services3Status = true;
        $this->title3 = $this->ourServices()->title_3;
        $this->des3 = $this->ourServices()->description_3;
    }

    public function closeServices3Modal()
    {
        $this->services3Status = false;
    }

    public function services3ave()
    {
        $this->ourServices()->update([
            'title_3' => $this->title3,
            'description_3' => $this->des3,
        ]);

        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function render()
    {
        return view('livewire.pages.our-services-page');
    }
}

// main_image_path' => null,
//             'intro_image_path' => null,
//             'our_services_title' => null,
//             'our_services_description' => null,
//             'title_1' => null,
//             'description_1' => null,
//             'title_3' => null,
//             'description_2' => null,
//             'title_3' => null,
//             'description_3' => null,
