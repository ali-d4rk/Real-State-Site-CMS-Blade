<?php

namespace Database\Seeders;

use App\Models\HomeSlider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class HomeSliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sourcePath = public_path('assets/images');
        $files = ['banner-01.webp', 'banner-02.webp', 'banner-03.webp'];

        foreach ($files as $file) {
            $sourceFile = $sourcePath . '/' . $file;

            if (file_exists($sourceFile)) {
                Storage::disk('public')->put(
                    'home-page/' . $file,
                    file_get_contents($sourceFile)
                );
            }
        }

        HomeSlider::create([
            'background' => 'home-page/' . 'banner-01.webp',  
            'title'      => 'Villa',
            'city'       => 'Zamalek, Cairo', 
            'country'    => 'Egypt',
        ]);
        HomeSlider::create([
            'background' => 'home-page/' . 'banner-02.webp',  
            'title'      => 'Apartment',
            'city'       => 'The 5th Settlement', 
            'country'    => 'Egypt',
        ]);
        HomeSlider::create([
            'background' => 'home-page/' . 'banner-03.webp',  
            'title'      => 'Office',
            'city'       => 'Maadi, Cairo', 
            'country'    => 'Egypt',
        ]);


    }
}
