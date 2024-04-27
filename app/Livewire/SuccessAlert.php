<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class SuccessAlert extends Component
{
    public $message;
    public $alertStatus = false;

    #[On('updateSuccess')]
    public function getUpdateMessage()
    {
        $this->message = 'Update successfully';
        $this->alertStatus = true;
    }

    #[On('createSuccess')]
    public function getCreateMessage()
    {
        $this->message = 'Create successfully';
        $this->alertStatus = true;
    }

    #[On('submitSuccess')]
    public function getSubmitMessage()
    {
        $this->message = 'Submit successfully';
        $this->alertStatus = true;
    }

    public function closeAlert()
    {
        $this->alertStatus = false;
        $this->reset('message');
    }

    public function render()
    {
        return view('livewire.success-alert');
    }
}
