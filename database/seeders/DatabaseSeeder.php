<?php

namespace Database\Seeders;

use App\Livewire\ClientsReview;
use App\Models\Aboutus;
use App\Models\BannerSection;
use App\Models\Blog;
use App\Models\ClientsReview as ModelsClientsReview;
use App\Models\Community;
use App\Models\Contactus;
use App\Models\HomeAboutus;
use App\Models\HomeCompanyContactInfo;
use App\Models\HomeCompanyObjective;
use App\Models\HomeFreequote;
use App\Models\HomeOurTeam;
use App\Models\HomePageIntroduction;
use App\Models\HomePartaner;
use App\Models\OurServices;
use App\Models\OurTeam;
use App\Models\PartanersAndAssociations;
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

        $bannerDatas = [
            "imagePath" => [
               null, null, null
            ],
            "description" => [
                null ,null, null

            ]
        ];

        foreach ($bannerDatas["imagePath"] as $key => $filePath) {
            $imageFilePath = $filePath;
            $index = $key;

            BannerSection::create([
                "banner_image_path" =>  $imageFilePath,
                "banner_description" => $bannerDatas['description'][$index],
            ]);
        }

        HomePageIntroduction::create([
            'intro_main_image_path' => null,
            'intro_title' =>  null,
            'intro_description' => null,
        ]);

        $homeCompanyInfos = [
            'imagePath' => [
               null, null, null,
            ],
            'description' => [
                null, null, null
            ]
        ];

        foreach ($homeCompanyInfos['imagePath'] as $index => $imgPath) {
            HomeCompanyObjective::create([
                'company_obj_image_path' => $imgPath,
                'company_objective' => $homeCompanyInfos['description'][$index]
            ]);
        }

        $homeAboutus = [
            'title' => [
                null, null, null,
            ],
            'description' => [
               null , null , null
            ]
        ];

        foreach ($homeAboutus['title'] as $key => $value) {
            HomeAboutus::create([
                'aboutus_title' => $value,
                'aboutus_descrption' => $homeAboutus['description'][$key]
            ]);
        }

        HomeFreequote::create([
            'free_quote_image_path' => null,
            "free_quote_description" => null,
        ]);

        $homeOurTeam = [
            'our_team_img_path' => [
               null, null, null, null, null , null
            ],
            'our_team_description' => [
                null, null, null, null, null, null

            ]
        ];

        foreach ($homeOurTeam['our_team_img_path'] as $key => $value) {
            HomeOurTeam::create([
                'our_team_img_path' => $value,
                'our_team_description' => $homeOurTeam['our_team_description'][$key]
            ]);
        }

        $logos = [
            null, null, null, null, null, null,
        ];

        foreach ($logos as $key => $value) {
            HomePartaner::create([
                'partaners_image_path' => $value,
            ]);
        }

       ModelsClientsReview::create([
        'client_name' =>  null,
        'client_company_name' => null,
        'client_image_path' => null,
        'client_positions' => null,
        'client_review' => null,
        'client_ratings' =>  null,
       ]);

        HomeCompanyContactInfo::create([
            'phone_number' => null,
            'working_hour' => null,
            'address' => null,
            'company_logo' => null,
        ]);

        Aboutus::create([
            'main_image_path' => null,
            'intro_image_path' => null,
            'company_history_description' => null,
            'title_1' => null,
            'description_1' => null,
            'title_2' => null,
            'description_2' => null,
            'title_3' => null,
            'description_3' => null,
        ]);

        PartanersAndAssociations::create([
            'main_image_path' => null,
            'partaners_description' => null,
        ]);

        OurServices::create([
            'main_image_path' => null,
            'intro_image_path' => null,
            'our_services_title' => null,
            'our_services_description' => null,
            'title_1' => null,
            'description_1' => null,
            'title_2' => null,
            'description_2' => null,
            'title_3' => null,
            'description_3' => null,
        ]);

        Community::create([
            'main_image_path' => null,
            'intro_image_path' => null,
            'community_title' => null,
            'community_description' => null,
        ]);

        Contactus::create([
            'main_image_path' => null
        ]);

        OurTeam::create([
            'main_image_path' => null,
            'ceo_image_path' => null,
            'ceo_name' => null,
            'ceo_description' => null,
            'quote' => null,
        ]);

        Blog::create([
            'main_image_path' => null,
            'aboutus_description' => null,
        ]);
    }
}
