<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Academic\Models\Schedule;
use App\Domain\Academic\Services\ScheduleService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function index()
    {
        return response()->json(Schedule::latest()->paginate(15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'study_group_id' => ['required', 'exists:study_groups,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['required', 'exists:users,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'starts_at' => ['required', 'date_format:H:i:s'],
            'ends_at' => ['required', 'date_format:H:i:s', 'after:starts_at'],
        ]);

        if (! $request->user() || ! $request->user()->hasAnyRole(['Admin','Kurikulum'])) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($this->hasConflict($data)) {
            return response()->json(['message' => 'Schedule conflict detected'], 422);
        }

        $schedule = Schedule::create($data);
        return response()->json($schedule, 201);
    }

    public function publish(Request $request, Schedule $schedule, ScheduleService $service)
    {
        if (! $request->user() || ! $request->user()->hasAnyRole(['Admin','Kurikulum'])) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $service->publish($schedule);
        return response()->json($schedule->fresh());
    }

    protected function hasConflict(array $data): bool
    {
        $q = Schedule::query()
            ->where('day_of_week', $data['day_of_week'])
            ->where(function ($query) use ($data) {
                $query->where('teacher_id', $data['teacher_id'])
                    ->orWhere('study_group_id', $data['study_group_id']);
            })
            ->where(function ($query) use ($data) {
                $query->whereBetween('starts_at', [$data['starts_at'], $data['ends_at']])
                    ->orWhereBetween('ends_at', [$data['starts_at'], $data['ends_at']])
                    ->orWhere(function ($sub) use ($data) {
                        $sub->where('starts_at', '<=', $data['starts_at'])
                            ->where('ends_at', '>=', $data['ends_at']);
                    });
            });

        return $q->exists();
        }
}
