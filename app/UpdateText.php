<?php

namespace App;

trait UpdateText
{
    public function updateText($updateText, $acceptModal, $columnName) {
        $acceptModal->update([
            $columnName => $updateText
        ]);
    }
}
