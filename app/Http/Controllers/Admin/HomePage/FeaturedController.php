<?php

namespace App\Http\Controllers\Admin\HomePage;

use App\Http\Controllers\Controller;
use App\Models\HomeFeature;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeaturedController extends Controller
{
    public function index(){
        $features = HomeFeature::find(1);
        $Specifications = json_decode($features->specifications, true);
        $properties = Property::pluck('title', 'id');

        return view('dashboard.homepage.featured.index',compact('features','Specifications','properties'));
    }

    public function update(Request $request){

        $validated = $request->validate([
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'hook'          => 'required|string|max:150',
            'spec_size'     => 'required|string|max:100',
            'spec_contract' => 'required|string|max:100',
            'spec_payment'  => 'required|string|max:100',
            'spec_saftey'   => 'required|string|max:100',
            'property_id'   => 'nullable|exists:properties,id',
        ]);
        
        $features = HomeFeature::find(1);

        if($request->property_id != null){
            $property = Property::with('images')->find($request->property_id);
            
            $first_iamge = $property->images->first();
            $image_path = $first_iamge->image_path;

            if(Storage::disk('public')->exists($features->image)){
                Storage::disk('public')->delete($features->image);
            }
            $features->image = $image_path;

            $Specifications = [
                    [
                        "title"=>"Total Flat Space",
                        "description"=>$property->area
                    ],
                    [
                        "title"=>"Contract",
                        "description"=>$property->contact_status
                    ],
                    [
                        "title"=>"Payment",
                        "description"=>$property->payment
                    ],
                    [
                        "title"=>"Safety",
                        "description"=>$property->safety
                    ],
                ];

            $features->hook = $property->title;
            $features->specifications = json_encode($Specifications);
            $features->save();

            return redirect()->back()->with('success','HomePage Features Updated From Your Properties!!!');
        }

        if($request->file('image')){
            if(Storage::disk('public')->exists($features->image)){
                Storage::disk('public')->delete($features->image);
            }

            $image_path = $request->file('image')->store('home-page','public');
            $features->image = $image_path;
        }

        $Specifications = [
                [
                    "title"=>"Total Flat Space",
                    "description"=>$request->spec_size
                ],
                [
                    "title"=>"Contract",
                    "description"=>$request->spec_contract
                ],
                [
                    "title"=>"Payment",
                    "description"=>$request->spec_payment
                ],
                [
                    "title"=>"Safety",
                    "description"=>$request->spec_saftey
                ],
            ];

        $features->hook = $request->hook;
        $features->specifications = json_encode($Specifications);
        $features->save();

        return redirect()->back()->with('success','HomePage Features Updated!!!');

    }
}
