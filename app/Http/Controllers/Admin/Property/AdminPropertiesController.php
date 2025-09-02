<?php

namespace App\Http\Controllers\Admin\Property;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPropertiesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $properties = Property::with('category','images')->get();

        // $category = $properties->category;
        
        // dd($properties);

        return view('dashboard.property.property.index',compact('properties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = PropertyCategory::get();
        return view('dashboard.property.property.add',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:2048',

            'property_category_id' => 'required|exists:property_categories,id',
            'sub_category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',

            'title' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'description' => 'required|string',

            'area' => 'required|numeric|min:0',
            'payment' => 'required|in:For Sale,For Rent',
            'contact_status' => 'required|in:Available,Under Review',

            'safety' => 'required|string|max:255',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'floor' => 'required|integer|min:0',
            'parking' => 'required|integer|min:0',
        ]);

        $property = Property::create($request->except('images'));
        $property_id = $property->id;

        if($request->file('images')){
            foreach( $request->file('images') as $image ){
                $store_path = "properties/".$property_id;
                $path = $image->store($store_path,'public');
                PropertyImage::create([
                    'property_id' => $property_id,
                    'image_path' => $path
                ]);
            }
        }else{
            // Default
            PropertyImage::create([
                'property_id' => $property_id,
                'image_path' => 'assets/images/property-01.jpg'
            ]);
        }

        
        return redirect()->route('properties.index')->with('success','Property Added Successfully !');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
                dd($id);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categories = PropertyCategory::get();
        $property = Property::with('category','images')->where('id',$id)->first();

        return view('dashboard.property.property.update',compact('property','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:2048',

            'property_category_id' => 'required|exists:property_categories,id',
            'sub_category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',

            'title' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'description' => 'required|string',

            'area' => 'required|numeric|min:0',
            'payment' => 'required|in:For Sale,For Rent',
            'contact_status' => 'required|in:Available,Under Review',

            'safety' => 'required|string|max:255',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'floor' => 'required|integer|min:0',
            'parking' => 'required|integer|min:0',
        ]);
        
        Property::updateOrCreate(
            ['id'=>$id],
            $request->except('images')
        );

        if($request->file('images')){
            foreach( $request->file('images') as $image ){
                $store_path = "properties/".$id;
                $path = $image->store($store_path,'public');
                PropertyImage::create([
                    'property_id' => $id,
                    'image_path' => $path
                ]);
            }
        }

        return redirect()->back()->with('success','Property Updated Successfully !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Delete the foldar that contain all images if it
        $dir = "properties/$id";
        Storage::disk('public')->deleteDirectory($dir);
        Property::destroy($id);

        return redirect()->back()->with('success','Property Deleted Successfully !');
    }
}
