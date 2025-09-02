<?php

namespace App\Http\Controllers\Admin\HomePage;

use App\Http\Controllers\Controller;
use App\Models\HomeVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index(){
        $video = HomeVideo::find(1);
        $achievements = json_decode($video->achievements,true);
        // dd($achievements);
        return view('dashboard.homepage.video.index',compact('video','achievements'));
    }

    public function update(Request $request){

        $validated = $request->validate([
            'source'       => 'nullable|in:upload,iframe',
            'video'        => 'nullable|required_if:source,upload|file|mimes:mp4,mov,avi,wmv|max:102400',
            'video_iframe' => 'nullable|required_if:source,iframe|string|max:1000',
            'title'        => 'required|string|max:150',
            'achiev_title_0' => 'required|string|max:100',
            'achiev_num_0'   => 'required|string|max:50',
            'achiev_title_1' => 'required|string|max:100',
            'achiev_num_1'   => 'required|string|max:50',
            'achiev_title_2' => 'required|string|max:100',
            'achiev_num_2'   => 'required|string|max:50',
            'achiev_title_3' => 'required|string|max:100',
            'achiev_num_3'   => 'required|string|max:50',
        ]);

        $video = HomeVideo::find(1);


        if($request->source == 'upload'){
            if($request->file('video')){
                if(Storage::disk('public')->exists($video->video)){
                    Storage::disk('public')->delete($video->video);
                }
                // dd($request->file('video'));
                $video_path = $request->file('video')->store('home-page','public');
                // dd($video_path);
            }
        }elseif($request->source == 'iframe'){
            $video_path = $request->video_iframe;        
        }else{
            $video_path = $request->video_iframe;
        }

        
        $achievements = [
            [ 
                "title"=>$request->achiev_title_0,
                "num"=>$request->achiev_num_0
            ],
            [ 
                "title"=>$request->achiev_title_1,
                "num"=>$request->achiev_num_1
            ],
            [ 
                "title"=>$request->achiev_title_2,
                "num"=>$request->achiev_num_2
            ],
        ];

        $video->achievements = json_encode($achievements);
        $video->title = $request->title;
        $video->video = $video_path;
        $video->save();


        return redirect()->back()->with('success','Video Section Updated Successfully !!');
        
    }
}
