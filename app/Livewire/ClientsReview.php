<?php

namespace App\Livewire;

use App\Models\ClientsReview as ModelsClientsReview;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ClientsReview extends Component
{

    #[Computed]
    public function clientsReview() {
        $clientsReview = ModelsClientsReview::get();
        return $clientsReview;
    }

    public function render()
    {
        return view('livewire.clients-review')->layout('components.layouts.app');
    }
}
