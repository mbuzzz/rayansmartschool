<?php

namespace App\Domain\Academic\Services;

use App\Domain\Academic\Models\Schedule;
use App\Domain\LMS\Models\Course;
use App\Domain\LMS\Models\CourseEnrollment;
use Illuminate\Support\Facades\DB;

class ScheduleService
{
    public function publish(Schedule $schedule): Schedule
    {
        return DB::transaction(function () use ($schedule) {
            if (! $schedule->is_published) {
                $schedule->is_published = true;
                $schedule->save();
            }

            $course = Course::firstOrCreate(
                ['schedule_id' => $schedule->id],
                ['title' => $this->courseTitle($schedule)]
            );

            $studentIds = DB::table('study_group_student')
                ->where('study_group_id', $schedule->study_group_id)
                ->pluck('user_id');

            foreach ($studentIds as $uid) {
                CourseEnrollment::firstOrCreate([
                    'course_id' => $course->id,
                    'user_id' => $uid,
                ]);
            }

            return $schedule->fresh();
        });
    }

    protected function courseTitle(Schedule $schedule): string
    {
        return 'Course '.$schedule->id;
    }
}

