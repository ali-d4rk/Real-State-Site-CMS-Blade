<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {   
        if (! File::exists(public_path('storage'))) {
            Artisan::call('storage:link');
        }

        $this->call([
            AdminSeeder::class,
            SiteConfigSeeder::class,
            HomeSliderSeeder::class,
            HomeFeatureSeeder::class,
            HomeVideoSeeder::class,
            PropertyCategorySeeder::class,
            PropertySeeder::class,
            PropertyImageSeeder::class,
            FAQSeeder::class
        ]);
    }
}
