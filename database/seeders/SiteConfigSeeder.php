<?php

namespace Database\Seeders;

use App\Models\SiteConfig;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SiteConfig::create([
            'logo' => 'logo.png',
            'phone' => '+201022593485',
            'email' => 'info@ali-d4rk.com',
            'location' => 'Cairo,Maddi',
            'google_location' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3456.2919576968025!2d31.286627000000003!3d29.971038399999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14583dafd66227f1%3A0xd0de03f9664f6750!2sAll%20Safe!5e0!3m2!1sen!2seg!4v1753376979682!5m2!1sen!2seg" width="100%" height="500px" frameborder="0" style="border:0; border-radius: 10px; box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.15);" allowfullscreen="""></iframe>',
            'social_instagram' => 'https://www.instagram.com/',
            'social_facebook' => 'https://www.facebook.com/',
            'social_linkedin' => 'https://www.linkedin.com/',
            'social_x' => 'https://www.x.com/'

        ]);
    }
}
