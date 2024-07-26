<?php

namespace App\Livewire\Pages;

use App\Livewire\SuccessAlert;
use App\Models\ContactForm;
use App\Models\Contactus;
use App\Models\HomeCompanyContactInfo;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class ContactusPage extends Component
{
    use WithFileUploads;
    use UpdateImage;

    public $contactusStatus = false;
    public $contact_us_type;
    public $createImages;
    #[Validate('required')]
    public $firstName = '';
    #[Validate('required')]
    public $lastName = '';
    #[Validate('required')]
    public $phoneNumber = '';
    #[Validate('required')]
    public $subject = '';
    #[Validate('required')]
    public $message = '';

    #[Computed]
    public function contactus() {
        $contactus = Contactus::first();
        return $contactus;
    }

    #[Computed]
    public function companyContactInfo() {
        $info = HomeCompanyContactInfo::first();
        return $info;
    }

    public function contactusModal($type) {
        $this->reset('createImages');
        $this->contact_us_type = $type;
        $this->contactusStatus = true;
    }

    public function closeContactusModal() {
        $this->contactusStatus = false;
    }

    // public function closeContactusImageModal() {
    //     $this->contactusStatus = false;
    // }

    public function choosePhoto() {

    }

    public function updateImage() {
        $newPhoto = $this->createImages;
        $oldPhoto = $this->contactus()->main_image_path;
        $imagePath = 'contactusImages';
        $acceptModal = $this->contactus();
        $columnName = 'main_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function updateFormImage() {
        $newPhoto = $this->createImages;
        $oldPhoto = $this->contactus()->form_image_path;
        $imagePath = 'formImages';
        $acceptModal = $this->contactus();
        $columnName = 'form_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function submitContactForm() {
        $this->validate();

        ContactForm::create([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'phone_number' => $this->phoneNumber,
            'subject' => $this->subject,
            'message' => $this->message
        ]);
        $this->reset('firstName', 'lastName', 'phoneNumber', 'subject', 'message');
        $this->dispatch('submitSuccess')->to(SuccessAlert::class);
    }


    public function render()
    {
        return view('livewire.pages.contactus-page');
    }
}
