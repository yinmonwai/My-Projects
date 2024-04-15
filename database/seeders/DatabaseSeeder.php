<?php

namespace Database\Seeders;

use App\Models\BannerSection;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $image1 = "storage/bannerImages/banner1.jpg";
        $image2 = "storage/bannerImages/banner2.jpg";
        $image3 = "storage/bannerImages/banner3.jpg";

        $bannerDatas = [
            "imagePath" => [
                $image1,
                $image2,
                $image3,
            ],
            "description" => [
                "Business and Finicial Services 1",
                "Business and Finicial Services 2",
                "Business and Finicial Services 3"

            ]
        ];

        foreach ($bannerDatas["imagePath"] as $key => $filePath) {
            $imageFilePath = $filePath;
            $index = $key;

            BannerSection::create([
                "banner_image_path" => 'bannerImages/' . $imageFilePath,
                "banner_description" => $bannerDatas['description'][$index],
            ]);
        }
    }
}
