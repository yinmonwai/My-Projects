<?php

namespace App;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

trait UpateImages
{
    public function updateMultiImage($newPhoto, $oldPhoto,  $imagePath, $acceptModal, $columnName)
    {
        $hashName = isset($newPhoto) ? uniqid() . $newPhoto?->hashName() : $oldPhoto;

        if ($newPhoto) {
            if (Storage::exists('public/' . $oldPhoto)) {
                Storage::delete('public/' . $oldPhoto);
            }
            $newPhoto->storeAs('public/' . $imagePath, $hashName);
            $acceptModal->update([
                $columnName => $imagePath . '/' . $hashName,
            ]);
        } else {
            $acceptModal->update([
                $columnName => $hashName,
            ]);
        }
    }

    public function updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName)
    {

        $hashName = isset($newPhoto) ? uniqid() . $newPhoto?->hashName() : $oldPhoto;

        if ($newPhoto) {
            if (Storage::exists('public/' . $oldPhoto)) {
                Storage::delete('public/' . $oldPhoto);
            }
            $newPhoto->storeAs('public/' . $imagePath, $hashName);
            $acceptModal->update([
                $columnName => $imagePath . '/' . $hashName,
            ]);
        } else {
            $acceptModal->update([
                $columnName => $oldPhoto
            ]);
        }
    }
}
