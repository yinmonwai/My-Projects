<?php

namespace Database\Seeders;

use App\Livewire\ClientsReview;
use App\Models\BannerSection;
use App\Models\ClientsReview as ModelsClientsReview;
use App\Models\HomeAboutus;
use App\Models\HomeCompanyObjective;
use App\Models\HomeFreequote;
use App\Models\HomeOurTeam;
use App\Models\HomePageIntroduction;
use App\Models\HomePartaner;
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

        $image1 = "bannerImages/banner1.jpg";
        $image2 = "bannerImages/banner2.jpg";
        $image3 = "bannerImages/banner3.jpg";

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
                "banner_image_path" =>  $imageFilePath,
                "banner_description" => $bannerDatas['description'][$index],
            ]);
        }

        HomePageIntroduction::create([
            'intro_main_image_path' => 'companyIntroImages/building.jpg',
            'intro_title' => 'We’re a group of professional money planner',
            'intro_description' => 'Donec ullamcorper nulla non metus auctor fringilla. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Aenean eu leo quam. Pellentesque ornare sem lacinia quam. Nulla vitae elit libero, a pharetra.'
        ]);

        $homeCompanyInfos = [
            'imagePath' => [
                'companyIntroImages/sub_img_1.jpg',
                'companyIntroImages/sub_img_2.jpg',
                'companyIntroImages/sub_img_3.jpg',
            ],
            'description' => [
                'We are group of professional money planner',
                'We are group of professional money planner',
                'We are group of professional money planner'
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
                'Ligula Nibh Ridiculus',
                'Ligula Nibh Ridiculus',
                'Ligula Nibh Ridiculus',
            ],
            'description' => [
                'Donec ullamcorper nulla non metus auctor fringilla. Cum sociis natoque penatibus etmagnis dis parturie nt montes, nascetur.',
                'Donec ullamcorper nulla non metus auctor fringilla. Cum sociis natoque penatibus etmagnis dis parturie nt montes, nascetur.',
                'Donec ullamcorper nulla non metus auctor fringilla. Cum sociis natoque penatibus etmagnis dis parturie nt montes, nascetur.'
            ]
        ];

        foreach ($homeAboutus['title'] as $key => $value) {
            HomeAboutus::create([
                'aboutus_title' => $value,
                'aboutus_descrption' => $homeAboutus['description'][$key]
            ]);
        }

        HomeFreequote::create([
            'free_quote_image_path' => 'freequotes/freequotes.avif',
            "free_quote_description" => 'Lorem Ipsum is simply dummy text of the printing Lorem Ipsum is simply'
        ]);

        $homeOurTeam = [
            'our_team_img_path' => [
                'ourTeamImages/team1.jpg',
                'ourTeamImages/team2.jpg',
                'ourTeamImages/team3.jpg',
                'ourTeamImages/team4.jpg',
                'ourTeamImages/team5.jpg',
            ],
            'our_team_description' => [
                'Donec ullamcorper nulla non metus auctor fringilla. Cum sociis natoque penatibus etmagnis dis parturie nt montes, nascetur.',
                'Donec ullamcorper nulla non metus auctor fringilla. Cum sociis natoque penatibus etmagnis dis parturie nt montes, nascetur.',
                'Donec ullamcorper nulla non metus auctor fringilla. Cum sociis natoque penatibus etmagnis dis parturie nt montes, nascetur.',
                'Donec ullamcorper nulla non metus auctor fringilla. Cum sociis natoque penatibus etmagnis dis parturie nt montes, nascetur.',
                'Donec ullamcorper nulla non metus auctor fringilla. Cum sociis natoque penatibus etmagnis dis parturie nt montes, nascetur.',
            ]
        ];

        foreach ($homeOurTeam['our_team_img_path'] as $key => $value) {
            HomeOurTeam::create([
                'our_team_img_path' => $value,
                'our_team_description' => $homeOurTeam['our_team_description'][$key]
            ]);
        }

        $logos = [
            'logoImages/logo1.png', 'logoImages/logo2.png', 'logoImages/logo3.png', 'logoImages/logo4.png', 'logoImages/logo5.png', 'logoImages/logo6.png'
        ];

        foreach ($logos as $key => $value) {
            HomePartaner::create([
                'partaners_image_path' => $value,
            ]);
        }

       ModelsClientsReview::create([
        'client_name' => 'Rebecca Garza',
        'client_company_name' =>'Villo steels',
        'client_image_path' => 'clientsReview/client1.png',
        'client_positions' => 'CEO',
        'client_review' => 'Donec ullamcorper nulla non metus auctor fringilla. Cum sociis natoque penatibus etmagnis dis parturie nt montes, nascetur',
        'client_ratings' => 5,
       ]);
    }
}
