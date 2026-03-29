<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@thamizhmann.com'],
            [
                'name' => 'நிர்வாகி',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Seed Tamil categories
        $categories = [
            ['name' => 'அரசியல்',    'slug' => 'arasiyal',      'color' => '#DC2626', 'order' => 1],
            ['name' => 'சமூகம்',     'slug' => 'samoham',       'color' => '#2563EB', 'order' => 2],
            ['name' => 'கலை',        'slug' => 'kalai',         'color' => '#7C3AED', 'order' => 3],
            ['name' => 'இலக்கியம்', 'slug' => 'ilakkiyam',     'color' => '#059669', 'order' => 4],
            ['name' => 'விளையாட்டு', 'slug' => 'vilayattu',    'color' => '#EA580C', 'order' => 5],
            ['name' => 'தொழில்நுட்பம்', 'slug' => 'thozhilnutpam', 'color' => '#0891B2', 'order' => 6],
            ['name' => 'வரலாறு',     'slug' => 'varalaru',      'color' => '#B45309', 'order' => 7],
            ['name' => 'சுகாதாரம்',  'slug' => 'sukadaram',    'color' => '#16A34A', 'order' => 8],
            ['name' => 'பொருளாதாரம்', 'slug' => 'porulataaram', 'color' => '#9333EA', 'order' => 9],
            ['name' => 'சினிமா',     'slug' => 'cinema',        'color' => '#E11D48', 'order' => 10],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }
    }
}
