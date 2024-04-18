<?php

namespace App;

use Illuminate\Support\Facades\Storage;

trait UpdateImage
{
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
