<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Makeup Services', // [cite: 106]
                'description' => 'From everyday subtle grooming to premium, high-end bridal and event makeovers.' // [cite: 115, 116, 124]
            ],
            [
                'name' => 'Hair Services', // [cite: 107]
                'description' => 'Professional hair styling, custom coloring treatments, and intensive hair repair packages.' // [cite: 118, 148]
            ],
            [
                'name' => 'Skin Care & Clinic', // [cite: 108]
                'description' => 'Advanced, hygienic skincare solutions and custom skin glow treatments designed for radiance.' // [cite: 117, 124]
            ],
            [
                'name' => 'Spa Services', // [cite: 109]
                'description' => 'Rejuvenating body massages and premium spa therapies to completely refresh your mind and body.' // [cite: 152]
            ],
            [
                'name' => 'Nail Services', // [cite: 110]
                'description' => 'Delicate, premium nail art, therapeutic manicures, and complete extensions with strict hygiene standards.' // [cite: 144, 232]
            ],
            [
                'name' => 'Aesthetic Treatments', // [cite: 111]
                'description' => 'Advanced, non-invasive aesthetic procedures delivered safely with personalized clinic care.' // [cite: 150, 156]
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
