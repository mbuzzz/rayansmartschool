<?php

namespace App\Http\Controllers\Settings;

use App\Domain\Settings\Models\AcademicLevel;
use App\Domain\Settings\Models\AppSetting;
use App\Domain\Settings\Models\GradingSystem;
use App\Domain\Settings\Models\SchoolType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $types = SchoolType::orderBy('name')->get();
        $levels = AcademicLevel::orderBy('name')->get();
        $gradings = GradingSystem::orderBy('name')->get();

        $general = AppSetting::firstOrCreate(['key' => 'general'], ['value' => []]);

        return view('settings.index', [
            'types' => $types,
            'levels' => $levels,
            'gradings' => $gradings,
            'general' => $general,
        ]);
    }

    public function store(Request $request)
    {
        if (! $request->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'school_type_id' => ['nullable', 'exists:school_types,id'],
            'academic_level_id' => ['nullable', 'exists:academic_levels,id'],
            'grading_system_id' => ['nullable', 'exists:grading_systems,id'],
            'locale' => ['nullable', 'string', 'max:10'],
        ]);

        $setting = AppSetting::firstOrCreate(['key' => 'general'], ['value' => []]);
        $data['detected_academic_level_code'] = null;
        $setting->value = $data;
        $setting->save();

        return back()->with('status', 'Pengaturan sekolah berhasil disimpan.');
    }
}
