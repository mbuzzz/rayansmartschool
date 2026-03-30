<?php

namespace Tests\Unit;

use App\Domain\Academic\Models\AcademicPeriod;
use App\Domain\Academic\Models\StudyGroup;
use App\Domain\Settings\Models\AcademicLevel;
use App\Domain\Settings\Models\AppSetting;
use App\Domain\Settings\Models\GradingSystem;
use App\Domain\Settings\Services\SchoolContextResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolContextResolverTest extends TestCase
{
    use RefreshDatabase;

    public function test_detects_level_from_school_name(): void
    {
        AcademicLevel::create(['code' => 'SMK', 'name' => 'SMK']);
        AppSetting::create(['key' => 'general', 'value' => ['school_name' => 'SMK Negeri 1']]);

        $resolver = app(SchoolContextResolver::class);
        $level = $resolver->detectAcademicLevel();

        $this->assertNotNull($level);
        $this->assertSame('SMK', $level->code);
    }

    public function test_detects_level_from_study_groups_when_name_unknown(): void
    {
        AcademicLevel::create(['code' => 'SMA', 'name' => 'SMA']);
        AcademicPeriod::create(['name' => '2025/2026', 'is_active' => true]);
        $periodId = AcademicPeriod::first()->id;
        StudyGroup::create(['name' => 'X-A', 'academic_period_id' => $periodId]);

        $resolver = app(SchoolContextResolver::class);
        $level = $resolver->detectAcademicLevel();

        $this->assertNotNull($level);
        $this->assertSame('SMA', $level->code);
    }

    public function test_resolve_returns_terminology_for_university(): void
    {
        AcademicLevel::create(['code' => 'UNIVERSITAS', 'name' => 'Universitas']);
        $gpa = GradingSystem::create(['code' => 'GPA_0_4', 'name' => 'IPK 0–4', 'schema' => ['min' => 0, 'max' => 4]]);
        $levelId = AcademicLevel::where('code', 'UNIVERSITAS')->first()->id;
        AppSetting::create(['key' => 'general', 'value' => ['academic_level_id' => $levelId]]);

        $context = app(SchoolContextResolver::class)->resolve();
        $this->assertSame('UNIVERSITAS', $context['level_code']);
        $this->assertSame('Mahasiswa', $context['terminology']['student']);
        $this->assertTrue($context['features']['sks']);
    }

    public function test_resolve_auto_assigns_default_grading_system_when_missing(): void
    {
        AcademicLevel::create(['code' => 'SD', 'name' => 'SD']);
        $grading = GradingSystem::create(['code' => 'NUMERIC_0_100', 'name' => 'Numerik 0–100', 'schema' => ['min' => 0, 'max' => 100]]);
        $levelId = AcademicLevel::where('code', 'SD')->first()->id;
        AppSetting::create(['key' => 'general', 'value' => ['academic_level_id' => $levelId]]);

        app(SchoolContextResolver::class)->resolve();

        $general = AppSetting::where('key', 'general')->first();
        $this->assertSame($grading->id, $general->value['grading_system_id'] ?? null);
    }
}
