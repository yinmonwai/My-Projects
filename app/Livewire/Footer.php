<?php

namespace App\Livewire;

use App\Models\Footer as ModelsFooter;
use App\Models\FooterServices;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Footer extends Component
{
    public $createModalStatus = false;
    public $title = '';
    public $description = '';
    public $updateModalStatus = false;
    public $id;
    public $updateTitle = '';
    public $updateDescription = '';
    public $footerServicesCreateStatus = false;
    public $number = 1;
    public $serviceName = [];
    public $serviceId;
    public $footerServicesUpdateStatus = false;
    public $updateServiceName = '';

    #[Computed]
    public function footer() {
        $footer = ModelsFooter::get();
        return $footer;
    }

    #[Computed]
    public function footerItem()
    {
        $footer = ModelsFooter::findOrFail($this->id);
        return $footer;
    }

    #[Computed]
    public function footerServices()
    {
       $services = FooterServices::get();
        return $services;
    }

    #[Computed]
    public function footerServicesItem()
    {
        $services = FooterServices::findOrFail($this->serviceId);
        return $services;
    }

    public function createModal() {
        $this->createModalStatus = true;
    }

    public function closeCreatemodal() {
        $this->createModalStatus = false;
    }

    public function save() {
        ModelsFooter::create([
            'title' => $this->title,
            'description' => $this->description,
        ]);
        $this->reset('title', 'description');
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function openUpdateModal($id) {
        $this->id = $id;
        $this->updateModalStatus = true;
        $this->updateTitle = $this->footerItem()->title;
        $this->updateDescription = $this->footerItem()->description;
    }

    public function closeUpdateModal(){
        $this->updateModalStatus = false;
    }

    public function update() {
        $this->footerItem()->update([
            'title' => $this->updateTitle,
            'description' => $this->updateDescription,
        ]);
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function delete($id) {
        ModelsFooter::findOrFail($id)->delete();
    }

    public function createServicesModal() {
        $this->footerServicesCreateStatus = true;
    }

    public function closeFooterCreateeModal() {
        $this->footerServicesCreateStatus = false;
    }

    public function increaseInput() {
        $this->number++;
    }

    public function decreaseInput() {
        $this->number--;
    }

    public function saveServices() {
       foreach ($this->serviceName as $item) {
            FooterServices::create([
                'service_name' => $item
            ]);
       }
        $this->serviceName = [];
        $this->dispatch('createSuccess')->to(SuccessAlert::class);
    }

    public function openServiceUpdateModal($id) {
        $this->serviceId = $id;
        $this->footerServicesUpdateStatus = true;
        $this->updateServiceName = $this->footerServicesItem()->service_name;
    }

    public function closeFooterUpdateModal() {
        $this->footerServicesUpdateStatus = false;
    }

    public function updateService() {
        $this->footerServicesItem()->update([
            'service_name' => $this->updateServiceName
        ]);
        $this->reset('updateServiceName');
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function deleteService($id) {
        FooterServices::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.footer');
    }
}
