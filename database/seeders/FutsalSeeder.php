<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FutsalVenue;
use App\Models\Field;

class FutsalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Admin User
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@futsal.com'],
            [
                'name' => 'Admin Futsal Bengkalis',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );

        // 2. Seed Venues and Fields
        $venues = [
            [
                'name' => 'Kenji Futsal',
                'description' => 'Lapangan futsal berkualitas dengan rumput sintetis premium, sirkulasi udara baik, dan parkir luas.',
                'address' => 'Jl. Senggoro, Bengkalis',
                'whatsapp_admin' => '6281234567890',
                'image_path' => 'venues/kenji.jpg',
                'fields' => [
                    ['name' => 'Lapangan Kenji', 'price_per_hour' => 150000]
                ]
            ],
            [
                'name' => 'Planet Futsal',
                'description' => 'Pusat futsal populer di Bengkalis memiliki 2 lapangan interlock standar kompetisi dengan pencahayaan memadai.',
                'address' => 'Jl. Kelapapati Darat, Bengkalis',
                'whatsapp_admin' => '6281234567890',
                'image_path' => 'venues/planet.jpg',
                'fields' => [
                    ['name' => 'Lapangan 1', 'price_per_hour' => 100000],
                    ['name' => 'Lapangan 2', 'price_per_hour' => 100000]
                ]
            ],
            [
                'name' => 'Keybon Futsal',
                'description' => 'Lapangan futsal nyaman menggunakan rumput sintetis, didukung fasilitas kantin, toilet bersih, dan mushola.',
                'address' => 'Jl. Wonosari, Bengkalis',
                'whatsapp_admin' => '6281234567890',
                'image_path' => 'venues/keybon.jpg',
                'fields' => [
                    ['name' => 'Lapangan Keybon', 'price_per_hour' => 120000]
                ]
            ],
            [
                'name' => 'Advas Futsal',
                'description' => 'Lapangan vinyl semi-indoor premium, sangat ideal untuk pertandingan cepat dan presisi bola yang tinggi.',
                'address' => 'Jl. Rimba Sekampung, Bengkalis',
                'whatsapp_admin' => '6281234567890',
                'image_path' => 'venues/advas.jpg',
                'fields' => [
                    ['name' => 'Lapangan Advas', 'price_per_hour' => 150000]
                ]
            ]
        ];

        foreach ($venues as $venueData) {
            $fields = $venueData['fields'];
            unset($venueData['fields']);

            $venue = FutsalVenue::updateOrCreate(
                ['name' => $venueData['name']],
                $venueData
            );

            foreach ($fields as $fieldData) {
                Field::updateOrCreate(
                    [
                        'futsal_venue_id' => $venue->id,
                        'name' => $fieldData['name']
                    ],
                    $fieldData
                );
            }
        }
    }
}
