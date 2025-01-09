<?php

namespace Database\Seeders;

use App\Models\NewInsight;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewInsightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     //
    // }
    public function run()
    {
        NewInsight::create([
            'main_image_path' => null,
            'form_image_path' => null,
        ]);
    }

}
