<?php

namespace Database\Seeders;

use App\Models\HomeFeature;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HomeFeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HomeFeature::create([
            'id'=>1,
            'hook'=>'Best Appartment & Sea view',
            'specifications'=> json_encode([
                [
                    "title"=>"Total Flat Space",
                    "description"=>"250 m2"
                ],
                [
                    "title"=>"Contract",
                    "description"=>"Contract Ready"
                ],
                [
                    "title"=>"Payment",
                    "description"=>"Payment Process"
                ],
                [
                    "title"=>"Safety",
                    "description"=>"24/7 Under Control"
                ],
            ]),
            'image'=>'homepage/featured.jpg'
            
        ]);
    }
}
