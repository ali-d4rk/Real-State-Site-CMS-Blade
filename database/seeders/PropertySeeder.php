<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   

        # I will create 3 records one property for each one category
        
        Property::create([
            "id"                   =>1,
            "property_category_id" => 1, 
            "sub_category"         => "Modern Condo", 
            "price"                => "1460000.000", 
            "title"                => "Luxury Downtown Condo with City Views",
            "address"              => "24 New Street, Miami, FL 33130", 
            "description"          => "Stunning modern condo in the heart of downtown Miami. This unit features floor-to-ceiling windows, high-end stainless steel appliances, and access to premium building amenities including a rooftop pool, fitness center, and 24/7 concierge service. Enjoy breathtaking city and bay views from your private balcony. Perfect for urban living.",
            "area"                 => "1250.00", 
            "payment"              => "For Sale",
            "contact_status"       => "Available", 
            "safety"               => "24/7 security",
            "bedrooms"             => 2,
            "bathrooms"            => 2.5, 
            "floor"                => 18,
            "parking"              => 2,
        ]);

        Property::create([
            "id"                   =>2,
            "property_category_id" => 2,
            "sub_category"         => "Family House",
            "price"                => "650000.000",
            "title"                => "Spacious Family Home in Quiet Suburb",
            "address"              => "123 Oak Avenue, Springfield, IL 62704",
            "description"          => "Charming single-family home located in a highly sought-after suburban neighborhood. Features include a large backyard, updated kitchen with granite countertops, and hardwood floors throughout. Excellent school district and close proximity to parks and shopping centers. Ideal for a growing family.",
            "area"                 => "2800.00",
            "payment"              => "For Sale",
            "contact_status"       => "Available",
            "safety"               => "Quiet resid.",
            "bedrooms"             => 4,
            "bathrooms"            => 3,
            "floor"                => 2,
            "parking"              => 2,
        ]);

        Property::create([
            "id"                   => 3,
            "property_category_id" => 3,
            "sub_category"         => "Office Space",
            "price"                => "3500.000",
            "title"                => "Prime Commercial Office Space",
            "address"              => "789 Business Blvd, Metropolis, NY 10001",
            "description"          => "Modern commercial office space available for lease in a bustling business district. This unit offers an open-plan layout, excellent natural light, and access to shared conference rooms and a kitchenette. Perfect for startups or established businesses looking for a prestigious address.",
            "area"                 => "1500.00",
            "payment"              => "For Rent",
            "contact_status"       => "Available",
            "safety"               => "controlled access",
            "bedrooms"             => 0, 
            "bathrooms"            => 2, 
            "floor"                => 5,
            "parking"              => 4,
        ]);


    }
}
