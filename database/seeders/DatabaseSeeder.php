<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        User::firstOrNew(['email' => 'admin@example.com'])
            ->forceFill([
                'name' => 'Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ])
            ->save();

        $this->call([
            CategorySeeder::class,
            SkillSeeder::class,
            TechnologySeeder::class,
            ProjectSeeder::class,
            ProjectRandomSeeder::class,
            ContactSeeder::class,
            // Pertemuan 13: data halaman /about dan /education
            ExperienceSeeder::class,
            EducationSeeder::class,
        ]);
    }
}
