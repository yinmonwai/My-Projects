<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class SuccessAlert extends Component
{
    public $message;
    public $alertStatus = false;

    #[On('updateSuccess')]
    public function getMessage() {
        $this->message = 'Update successfully';
        $this->alertStatus = true;
    }

    public function closeAlert() {
        $this->alertStatus = false;
    }
 
     public function render()
    {
        return view('livewire.success-alert');
    }
}
