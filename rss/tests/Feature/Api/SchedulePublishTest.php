<?php

namespace Tests\Feature\Api;

use App\Domain\Academic\Models\AcademicPeriod;
use App\Domain\Academic\Models\Schedule;
use App\Domain\Academic\Models\StudyGroup;
use App\Domain\Academic\Models\Subject;
use App\Domain\LMS\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SchedulePublishTest extends TestCase
{
    use RefreshDatabase;

    public function test_publish_schedule_creates_course_and_enrolls_students(): void
    {
        Role::findOrCreate('Kurikulum');

        $admin = User::factory()->create();
        $admin->assignRole('Kurikulum');
        Sanctum::actingAs($admin);

        $subject = Subject::create(['code' => 'FIS', 'name' => 'Fisika']);
        $period = AcademicPeriod::create(['name' => '2025/2026', 'is_active' => true]);
        $group = StudyGroup::create(['name' => 'X-A', 'academic_period_id' => $period->id]);

        $student = User::factory()->create();
        DB::table('study_group_student')->insert([
            'study_group_id' => $group->id,
            'user_id' => $student->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $teacher = User::factory()->create();

        $res = $this->postJson('/api/v1/schedules', [
            'study_group_id' => $group->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day_of_week' => 1,
            'starts_at' => '08:00:00',
            'ends_at' => '09:00:00',
        ])->assertCreated();

        $scheduleId = $res->json('id');
        $this->postJson("/api/v1/schedules/{$scheduleId}/publish")->assertOk();

        $course = Course::where('schedule_id', $scheduleId)->first();
        $this->assertNotNull($course);
        $this->assertDatabaseHas('course_enrollments', [
            'course_id' => $course->id,
            'user_id' => $student->id,
        ]);
    }
}

