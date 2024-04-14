<?php

namespace App\Http\Controllers;

use App\Events\CreateEvent;
use App\Models\BannerSection;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    // create banner
    public function createBanner(Request $request) {
        $datas = $request->all();

        foreach ($datas as $data) {
            BannerSection::create([
                "banner_image_path" => $request->imagePath,
                "banner_description" => $request->description,
            ]);
        }
        return response()->json("creat successfully");
    }

    // get banner info
    public function getBannerInfo() {
        $data = BannerSection::get();

        return response()->json($data);
    }
}
