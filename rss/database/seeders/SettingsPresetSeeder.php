<?php

namespace Database\Seeders;

use App\Domain\Settings\Models\AcademicLevel;
use App\Domain\Settings\Models\GradingSystem;
use App\Domain\Settings\Models\SchoolType;
use Illuminate\Database\Seeder;

class SettingsPresetSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['code' => 'SD', 'name' => 'SD'],
            ['code' => 'MI', 'name' => 'MI'],
            ['code' => 'SMP', 'name' => 'SMP'],
            ['code' => 'MTS', 'name' => 'MTs'],
            ['code' => 'SMA', 'name' => 'SMA'],
            ['code' => 'MA', 'name' => 'MA'],
            ['code' => 'SMK', 'name' => 'SMK'],
            ['code' => 'UNIVERSITAS', 'name' => 'Universitas'],
        ];

        foreach ($levels as $l) {
            AcademicLevel::firstOrCreate(['code' => $l['code']], $l);
        }

        $types = [
            ['code' => 'PUBLIC', 'name' => 'Negeri'],
            ['code' => 'PRIVATE', 'name' => 'Swasta'],
            ['code' => 'VOCATIONAL', 'name' => 'Kejuruan'],
            ['code' => 'INTERNATIONAL', 'name' => 'Internasional'],
        ];

        foreach ($types as $t) {
            SchoolType::firstOrCreate(['code' => $t['code']], $t);
        }

        GradingSystem::firstOrCreate(
            ['code' => 'NUMERIC_0_100'],
            [
                'name' => 'Numerik 0–100',
                'schema' => ['min' => 0, 'max' => 100, 'passing' => 75],
            ]
        );

        GradingSystem::firstOrCreate(
            ['code' => 'GPA_0_4'],
            [
                'name' => 'IPK 0–4',
                'schema' => ['min' => 0, 'max' => 4, 'precision' => 2],
            ]
        );
    }
}
