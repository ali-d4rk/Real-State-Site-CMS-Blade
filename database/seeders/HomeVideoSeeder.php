<?php

namespace Database\Seeders;

use App\Models\HomeVideo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeVideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HomeVideo::create([
            'id'=>1,
            'title'=>'Get Closer View & Different Feeling',
            'achievements'=> json_encode([
                [
                    "title"=>"Awwards Won 2023",
                    "num"=>"34"
                ],
                [
                    "title"=>"Years Experience",
                    "num"=>"12"
                ],
                [
                    "title"=>" Buildings Finished Now",
                    "num"=>"24"
                ],

            ]),
            'video'=>'<iframe width="100%" height="400"src="https://www.youtube.com/embed/F0dmdYUoopw?si=xPfaNgF6KAws6vyG?autoplay=1&mute=1&rel=0&showinfo=0&controls=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen> </iframe>'
        ]);
    }
}
