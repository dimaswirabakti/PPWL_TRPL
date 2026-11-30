<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    /**
     * Baris UGM selaras dengan teks halaman Education. SMA Contoh adalah data contoh fiktif.
     * firstOrCreate membuat seeder aman dijalankan berulang kali.
     */
    public function run(): void
    {
        $educations = [
            [
                'institution' => 'Universitas Gadjah Mada',
                'degree' => 'D4',
                'major' => 'Teknik Rekayasa Perangkat Lunak',
                'start_year' => 2025,
                'end_year' => null,
            ],
            [
                'institution' => 'SMA Contoh',
                'degree' => 'SMA',
                'major' => 'IPA',
                'start_year' => 2022,
                'end_year' => 2025,
            ],
        ];

        foreach ($educations as $education) {
            Education::firstOrCreate(
                ['institution' => $education['institution'], 'degree' => $education['degree']],
                $education,
            );
        }
    }
}
