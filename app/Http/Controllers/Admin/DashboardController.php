<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Models\FAQ;
use App\Models\Property;
use App\Models\PropertyCategory;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //

    public function index(){
        $categories = PropertyCategory::with('properties')->get();
        $categories_count = $categories->count();

        $properties = Property::get()->count();

        $recent_messages = ContactUs::orderBy('created_at', 'desc')->limit(5)->get();
        $contacts = ContactUs::get();
        $contacts_count = $contacts->count();

        $faqs = FAQ::get();
        $faqs_count = $faqs->count();

        // dd($faqs_count);

        $count = [
            'categories'    =>  $categories_count,
            'properties'    =>  $properties,
            'contacts'      =>  $contacts_count,
            'faqs'          =>  $faqs_count,
        ];
        // dd($count);


        return view('dashboard.index',compact('count','categories','faqs','recent_messages'));
    }
}
