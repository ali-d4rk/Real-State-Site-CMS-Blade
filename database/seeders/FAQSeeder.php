<?php

namespace Database\Seeders;

use App\Models\FAQ;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FAQSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FAQ::create([
            'question' => 'What documents are required to buy an apartment or villa?',
            'answer'   => 'You will typically need your national ID or passport, proof of income, and in some cases a pre-approval letter from your bank.'
        ]);
        FAQ::create([
            'question' => 'Can I schedule a visit before making a purchase decision?',
            'answer'   => 'Yes, you can schedule a property visit through our website or by contacting our agents. Visits can be arranged for apartments, villas, and houses.'
        ]);
        FAQ::create([
            'question' => 'Do you offer financing options for properties?',
            'answer'   => 'Yes, we work with multiple banks to provide flexible mortgage and financing plans for buyers, depending on eligibility.'
        ]);


    }
}
