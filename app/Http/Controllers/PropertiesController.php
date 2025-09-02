<?php

namespace App\Http\Controllers;

use App\Models\FAQ;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\SiteConfig;
use Illuminate\Http\Request;

class PropertiesController extends Controller
{
    //



    public function index(){
        $setting = SiteConfig::find(1);
        $categories = PropertyCategory::get();
        $properties = Property::with('category','images')->paginate(9);

        return view('properties',compact('setting','categories','properties'));
    }


    public function property_details($id){
        $setting = SiteConfig::find(1);
        $property_details = Property::with('category')->find($id);

        # Beast Deal Section
        $best_deals = PropertyCategory::with('properties.images')->get();


        # FAQs
        $faqs = FAQ::get();

        return view('property-details',compact('setting','property_details','best_deals','faqs'));
    }


    
}
