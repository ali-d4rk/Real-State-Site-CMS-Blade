<?php

namespace Database\Seeders;

use App\Models\PropertyImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertyImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        # Im create 2 images for each property if previous property seeder 
        PropertyImage::create([
            'property_id'   => 1,
            'image_path'    => 'assets/images/property-01.jpg'
        ]);
        PropertyImage::create([
            'property_id'   => 1,
            'image_path'    => 'assets/images/property-02.jpg'
        ]);

        
        PropertyImage::create([
            'property_id'   => 2,
            'image_path'    => 'assets/images/property-03.jpg'
        ]);
        PropertyImage::create([
            'property_id'   => 2,
            'image_path'    => 'assets/images/property-04.jpg'
        ]);


        PropertyImage::create([
            'property_id'   => 3,
            'image_path'    => 'assets/images/property-05.jpg'
        ]);
        PropertyImage::create([
            'property_id'   => 3,
            'image_path'    => 'assets/images/property-06.jpg'
        ]);






    }
}
