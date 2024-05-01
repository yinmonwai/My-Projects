<?php

namespace App\Livewire;

use App\Models\ClientsReview as ModelsClientsReview;
use App\UpateImages;
use App\UpdateImage;
use App\UpdateImages;
use App\UpdateText;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ClientsReview extends Component
{
    use WithFileUploads;
    use UpdateText;
    use UpdateImage;

    public $clientReviewUpdateStatus = false;
    public $clientReviewCreateStatus = false;
    public $id;
    public $images;
    public $clientName = '';
    public $companyName = '';
    public $clientPositions = '';
    public $review = '';
    public $rating;
    public $createImages;
    public $createClientName = '';
    public $createCompanyName = '';
    public $createClientPositions = '';
    public $createReview = '';
    public $createRating = '1';

    #[Computed]
    public function clientsReview()
    {
        $clientsReview = ModelsClientsReview::get();
        return $clientsReview;
    }

    #[Computed]
    public function clientReviewItem()
    {
        $clientsReview = ModelsClientsReview::findOrFail($this->id);
        return $clientsReview;
    }

    public function openModal($id)
    {
        $this->id = $id;
        $this->clientReviewUpdateStatus = true;
        $this->clientName = $this->clientReviewItem()->client_name;
        $this->companyName = $this->clientReviewItem()->client_company_name;
        $this->clientPositions = $this->clientReviewItem()->client_positions;
        $this->review = $this->clientReviewItem()->client_review;
        $this->rating = $this->clientReviewItem()->client_ratings;
    }

    public function closeModal()
    {
        $this->clientReviewUpdateStatus = false;
    }

    public function choosePhoto()
    {
    }

    public function update()
    {
        $newPhoto = $this->images;
        $oldPhoto = $this->clientReviewItem()->client_image_path;
        $imagePath = 'clientsReview';
        $acceptModal = $this->clientReviewItem();
        $columnName = 'client_image_path';
        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);

        $acceptModal->update([
            'client_name' => $this->clientName,
            'client_company_name' => $this->companyName,
            'client_positions' => $this->clientPositions,
            'client_review' => $this->review,
            'client_ratings' => $this->rating,
        ]);

        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function createClientReview()
    {
        $this->clientReviewCreateStatus = true;
    }

    public function closeCreateModal()
    {
        $this->clientReviewCreateStatus = false;
    }

    public function save()
    {
        if (isset($this->createImages)) {
            $hashName = uniqid() . $this->createImages->hashName();
            $this->createImages->storeAs('public/clientsReview', $hashName);
        }

        ModelsClientsReview::create([
            'client_image_path' => 'clientsReview/' . $hashName,
            'client_name' => $this->createClientName,
            'client_company_name' => $this->createCompanyName,
            'client_positions' => $this->createClientPositions,
            'client_review' => $this->createReview,
            'client_ratings' => $this->createRating,
        ]);
        redirect()->route('page@home');
    }

    public function deleteClientReview($id)
    {
        ModelsClientsReview::findOrFail($id)->delete();
        redirect()->route('page@home');
    }

    public function render()
    {
        $clientsReview = $this->clientsReview();
        return view('livewire.clients-review', compact('clientsReview'))->layout('components.layouts.app');
    }
}
