<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteConfigController extends Controller
{
    public function index(){
        $setting = SiteConfig::find(1);
        
        return view('dashboard.site-config.index',compact('setting'));

    }

    public function update(Request $request){

        $request->validate([
            'logo'            => 'nullable|mimes:jpeg,png,jpg,svg|max:2048',
            'mobile'          => 'required|string|max:20',
            'email'           => 'required|email',
            'location'        => 'required|string|max:255',
            'google_location' => 'required',
            'facebook'        => 'required|url',
            'instagram'       => 'required|url',
            'linkedin'        => 'required|url',
            'x'               => 'required|url',
        ]);

        $setting = SiteConfig::find(1);


        if($request->file('logo')){
            if(Storage::disk('public')->exists($setting->logo)){
                Storage::disk('public')->delete($setting->logo);
            }
            
            $path = $request->file('logo')->store('site-config','public');
            $setting->logo = $path;
        }

        $setting->phone  = $request->mobile;
        $setting->email  = $request->email;
        $setting->location  = $request->location;
        $setting->google_location  = $request->google_location;
        $setting->social_instagram  = $request->instagram;
        $setting->social_facebook  = $request->facebook;
        $setting->social_linkedin  = $request->linkedin;
        $setting->social_x  = $request->x;
        $setting->save();

        return redirect()->route('site-config.index')->with('success','Settings updated successfully!!');  

    }
}
