<?php

namespace App\Http\Controllers\Admin\HomePage;

use App\Http\Controllers\Controller;
use App\Models\HomeSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = HomeSlider::get();

        return view('dashboard.homepage.slider.index',compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.homepage.slider.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'slider'  => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // background image
            'title'   => 'required|string|max:100',
            'country' => 'required|string|max:50',
            'city'    => 'required|string|max:50',
        ]);

        $slider_path = $request->file('slider')->store('home-page','public');
        HomeSlider::create([
            'background' => $slider_path,
            'title' => $request->title,
            'city' => $request->city,
            'country' => $request->country,
        ]);
        
        return redirect()->route('slider.index')->with('success','Slider Add Successfully!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $slider = HomeSlider::find($id);
        $background = Storage::url($slider->background);
        // dd($slider);
        return view('dashboard.homepage.slider.update',compact('slider','background'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'background' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'title'      => 'required|string|max:100',
            'city'       => 'required|string|max:50',
            'country'    => 'required|string|max:50',
        ]);

        $slider = HomeSlider::findOrfail($id);
        if($request->file('background')){
            if(Storage::disk('public')->exists($slider->background)){
                Storage::disk('public')->delete($slider->background);
            }
            $slider_path = $request->file('background')->store('home-page','public');
        }else{
            $slider_path = $slider->background;
        }

        HomeSlider::updateOrcreate(
            ['id'=>$id],
            [
            'background' => $slider_path,
            'title' => $request->title,
            'city' => $request->city,
            'country' => $request->country,
        ]);
        return redirect()->back()->with('success','Slider Updated Successfully!!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $slide = HomeSlider::find($id);
        if(Storage::disk('public')->exists($slide->background)){
            Storage::disk('public')->delete($slide->background);
        }
        HomeSlider::destroy($id);
        return redirect()->route('slider.index')->with('success','Slider Deleted Successfully!!');
    }
}
