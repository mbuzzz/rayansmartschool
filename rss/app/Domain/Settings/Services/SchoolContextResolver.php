<?php

namespace App\Domain\Settings\Services;

use App\Domain\Academic\Models\StudyGroup;
use App\Domain\Settings\Models\AcademicLevel;
use App\Domain\Settings\Models\AppSetting;
use App\Domain\Settings\Models\GradingSystem;
use Illuminate\Support\Str;

class SchoolContextResolver
{
    public function resolve(): array
    {
        $general = AppSetting::where('key', 'general')->first();
        $generalValue = $general?->value ?? [];

        $academicLevelId = $generalValue['academic_level_id'] ?? null;
        $academicLevel = $academicLevelId ? AcademicLevel::find($academicLevelId) : null;

        if (! $academicLevel) {
            $detected = $this->detectAcademicLevel();
            if ($detected) {
                $general = $general ?? AppSetting::firstOrCreate(['key' => 'general'], ['value' => []]);
                $generalValue['academic_level_id'] = $detected->id;
                $generalValue['detected_academic_level_code'] = $detected->code;
                $general->value = $generalValue;
                $general->save();
                $academicLevel = $detected;
            }
        }

        $levelCode = $academicLevel?->code ?? 'SD';

        $general = $general ?? AppSetting::firstOrCreate(['key' => 'general'], ['value' => []]);
        $generalValue = $general->value ?? [];
        $generalValue = is_array($generalValue) ? $generalValue : [];

        if (empty($generalValue['grading_system_id'])) {
            $defaultGradingCode = $levelCode === 'UNIVERSITAS' ? 'GPA_0_4' : 'NUMERIC_0_100';
            $grading = GradingSystem::where('code', $defaultGradingCode)->first();
            if ($grading) {
                $generalValue['grading_system_id'] = $grading->id;
                $general->value = $generalValue;
                $general->save();
            }
        }

        return [
            'level_code' => $levelCode,
            'level_name' => $academicLevel?->name ?? 'Sekolah Dasar',
            'terminology' => $this->terminology($levelCode),
            'features' => $this->features($levelCode),
            'workflow' => $this->workflow($levelCode),
            'class_structure' => $this->classStructure($levelCode),
        ];
    }

    public function detectAcademicLevel(): ?AcademicLevel
    {
        $general = AppSetting::where('key', 'general')->first();
        $generalValue = $general?->value ?? [];
        $name = Str::lower((string) ($generalValue['school_name'] ?? ''));

        $code = $this->detectFromName($name) ?? $this->detectFromStudyGroups();

        return $code ? AcademicLevel::where('code', $code)->first() : null;
    }

    protected function detectFromName(string $name): ?string
    {
        $patterns = [
            'UNIVERSITAS' => ['universitas', 'univ', 'kampus', 'college'],
            'SMK' => ['smk'],
            'MA' => [' ma ', 'madrasah aliyah', 'ma.'],
            'SMA' => ['sma'],
            'MTS' => ['mts', 'mt s', 'madrasah tsanawiyah'],
            'SMP' => ['smp'],
            'MI' => [' mi ', 'madrasah ibtidaiyah', 'mi.'],
            'SD' => ['sd'],
        ];

        foreach ($patterns as $code => $keys) {
            foreach ($keys as $k) {
                if (Str::contains($name, $k)) {
                    return $code;
                }
            }
        }

        return null;
    }

    protected function detectFromStudyGroups(): ?string
    {
        $names = StudyGroup::query()
            ->limit(50)
            ->pluck('name')
            ->map(fn ($n) => Str::upper((string) $n));

        foreach ($names as $n) {
            if (Str::contains($n, ['SEMESTER', 'SKS', 'S1', 'S2', 'S3'])) {
                return 'UNIVERSITAS';
            }
        }

        foreach ($names as $n) {
            if (preg_match('/\b(X|XI|XII)\b/', $n) === 1) {
                return 'SMA';
            }
        }

        foreach ($names as $n) {
            if (preg_match('/\b(VII|VIII|IX)\b/', $n) === 1) {
                return 'SMP';
            }
        }

        foreach ($names as $n) {
            if (preg_match('/\b(I|II|III|IV|V|VI)\b/', $n) === 1) {
                return 'SD';
            }
        }

        return null;
    }

    protected function terminology(string $levelCode): array
    {
        return match ($levelCode) {
            'UNIVERSITAS' => [
                'student' => 'Mahasiswa',
                'teacher' => 'Dosen',
                'guardian' => 'DPA',
                'report' => 'KHS',
            ],
            default => [
                'student' => 'Siswa',
                'teacher' => 'Guru',
                'guardian' => 'Wali Kelas',
                'report' => 'Rapor',
            ],
        };
    }

    protected function features(string $levelCode): array
    {
        $base = [
            'ppdb' => true,
            'sis' => true,
            'lms' => true,
            'scheduling' => true,
            'grading' => true,
            'reports' => true,
            'extracurricular' => true,
            'finance' => true,
        ];

        if ($levelCode === 'UNIVERSITAS') {
            $base['ppdb'] = false;
            $base['sks'] = true;
            $base['thesis'] = true;
        } else {
            $base['sks'] = false;
            $base['homeroom'] = true;
        }

        return $base;
    }

    protected function workflow(string $levelCode): array
    {
        return match ($levelCode) {
            'UNIVERSITAS' => [
                'curriculum_mode' => 'sks',
                'report_mode' => 'transcript',
                'grading_mode' => 'gpa',
            ],
            default => [
                'curriculum_mode' => 'package',
                'report_mode' => 'rapor',
                'grading_mode' => 'numeric',
            ],
        };
    }

    protected function classStructure(string $levelCode): array
    {
        return match ($levelCode) {
            'SD', 'MI' => [
                'type' => 'grade',
                'grades' => [1, 2, 3, 4, 5, 6],
            ],
            'SMP', 'MTS' => [
                'type' => 'grade',
                'grades' => [7, 8, 9],
            ],
            'SMA', 'MA', 'SMK' => [
                'type' => 'grade',
                'grades' => [10, 11, 12],
                'tracks' => $levelCode === 'SMK' ? ['Kejuruan'] : ['IPA', 'IPS'],
            ],
            'UNIVERSITAS' => [
                'type' => 'semester',
                'semesters' => [1, 2, 3, 4, 5, 6, 7, 8],
            ],
            default => [
                'type' => 'grade',
                'grades' => [],
            ],
        };
    }
}
