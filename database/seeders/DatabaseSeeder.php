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
use Illuminate\Support\Facades\Hash;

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

        User::create([
            'name' => 'admin',
            'email' => 'admin@dennisfinance.com.au',
            'is_admin' => 1,
            'password' => Hash::make('123')
        ]);

        HomePageIntroduction::create([
            'intro_main_image_path' => null,
            'intro_title' => null,
            'intro_description' => null,
        ]);

        for ($i=0; $i < 3; $i++) {
            HomeCompanyObjective::create([
                'company_obj_image_path' => null,
                'company_objective' => null,
            ]);

            HomeAboutus::create([
                'aboutus_title' => null,
                'aboutus_descrption' => null
            ]);
        }


        HomeFreequote::create([
            'free_quote_image_path' => null,
            "free_quote_description" => null,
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
            'main_image_path' => null,
            'form_image_path' => null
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
