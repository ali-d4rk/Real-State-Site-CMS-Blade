<?php

namespace App\Http\Controllers;

use App\Models\FAQ;
use App\Models\HomeFeature;
use App\Models\HomeSlider;
use App\Models\HomeVideo;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\SiteConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    //

    public function index(){

        # Setting
        $setting = SiteConfig::find(1);

        // Its for handle if logo set from migration
        if(Storage::disk('public')->exists($setting->logo)){
            $logo = Storage::url($setting->logo);
        }else{
            $logo = $setting->logo;
        }


        # Slider
        $sliders = HomeSlider::get();

        # Featured
        $features = HomeFeature::find(1);
        $features_spc = json_decode($features->specifications);


        # Video Section 
        $video = HomeVideo::find(1);
        $achievements = json_decode($video->achievements,true);
        // dd($achievements);

        # Beast Deal Section
        $best_deals = PropertyCategory::with('properties.images')->get();
        

        # Properties 
        $properties = Property::with('images')->inRandomOrder()->limit(6)->get();

        #FAQs
        $faqs = FAQ::get();
        
        return view('index',compact('setting','sliders','features','features_spc','video','achievements','best_deals','properties','faqs'));
    }
}
