<?php

namespace App\Livewire;

use App\Models\ContactForm;
use App\Models\HomeCompanyContactInfo;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class NavigationBar extends Component
{
    use WithFileUploads;
    use UpdateImage;
    use WithPagination;

    public $updateImageStatus = false;
    public $updatePhoneStatus = false;
    // public $updateEmailStatus = false;
    // public $updateWorkingHourStatus = false;
    public $updateAddressStatus = false;
    public $createImages;
    public $phoneNumber = '';
    public $workingHour = '';
    public $address = '';
    public $email='';
    public $inboxStatus = false;


    public $confirmDelete = false;
    public $contactToDelete = null;

    #[Computed]
    public function companyContactInfo() {
        $info = HomeCompanyContactInfo::first();
        return $info;
    }

    #[Computed]
    public function contactForm()
    {
        $form = ContactForm::simplePaginate(2);
        return $form;
    }

    public function updateImageModal() {
        $this->updateImageStatus = true;
    }

    public function closeUpdateImageModal() {
        $this->updateImageStatus = false;
    }

    public function saveImage() {
        $newPhoto = $this->createImages;
        $oldPhoto = $this->companyContactInfo()->company_logo;
        $imagePath = 'companyLogo';
        $acceptModal = $this->companyContactInfo();
        $columnName = 'company_logo';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->reset('createImages');
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function choosePhoto() {

    }

    // public function updateEmailModal() {
    //     $this->updateEmailStatus = true;
    //     $this->email = $this->companyContactInfo()->email;
    // }

    // public function closeUpdateEmailModal() {
    //     $this->updateEmailStatus = false;
    // }

    // public function saveemail() {
    //     $this->companyContactInfo()->update([
    //         'email' => $this->email,
    //     ]);
    //     $this->dispatch('createSuccess')->to(SuccessAlert::class);
    // }


    // public function updatePhoneModal() {
    //     $this->updatePhoneStatus = true;
    //     $this->phoneNumber = $this->companyContactInfo()->phone_number;
    //     $this->email=$this->companyContactInfo()->email;
    //     $this->workingHour=$this->companyContactInfo()->working_hour;
    //     $this->address=$this->companyContactInfo()->address;
    // }

    // public function closeUpdatePhoneModal() {
    //     $this->updatePhoneStatus = false;
    // }

    // public function savePhonenumber() {
    //     $this->companyContactInfo()->update([
    //         'phone_number' => $this->phoneNumber,
    //         'email'=>$this->email,
    //         'working_hour'=>$this->workingHour,
    //         'address'=>$this->address,
    //     ]);
    //     $this->dispatch('createSuccess')->to(SuccessAlert::class);
    // }
    // public function updateWorkingHourModal() {
    //     $this->updateWorkingHourStatus = true;
    //     $this->workingHour = $this->companyContactInfo()->working_hour;
    // }

    // public function closeUpdateWorkingHourModal() {
    //     $this->updateWorkingHourStatus = false;
    // }

    // public function saveWorkingHour() {
    //     $this->companyContactInfo()->update([
    //         'working_hour' => $this->workingHour
    //     ]);
    //     $this->dispatch('createSuccess')->to(SuccessAlert::class);
    // }

    // public function updateAddressModal() {
    //     $this->updateAddressStatus = true;
    // }

    // public function closeUpdateAddressModal(){
    //     $this->updateAddressStatus = false;
    // }

    // public function saveAddress() {
    //     $this->companyContactInfo()->update([
    //         'address' => $this->address
    //     ]);
    //     $this->dispatch('createSuccess')->to(SuccessAlert::class);
    // }
    public function deleteTeamMember($itemId)
    {
        $this->contactToDelete = $itemId;
        $this->confirmDelete = true;
    }
    public function confirmDeletion()
    {
        $item = ContactForm::findOrFail($this->contactToDelete);
        $item->delete();
        $this->confirmDelete = false;  
        session()->flash('message', 'ContactUs deleted successfully.');
    }
    public function cancelDeletion()
    {
        $this->confirmDelete = false;  
    }
    public function showHideInbox() {
        $this->inboxStatus = true;
    }

    public function closeInbox() {
        $this->inboxStatus = false;
    }

    public function render()
    {
        return view('livewire.navigation-bar');
    }
}
