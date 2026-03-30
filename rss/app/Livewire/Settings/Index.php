<?php

namespace App\Livewire\Settings;

use App\Domain\Settings\Models\AcademicLevel;
use App\Domain\Settings\Models\AppSetting;
use App\Domain\Settings\Models\GradingSystem;
use App\Domain\Settings\Models\SchoolType;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Flux\Flux;

class Index extends Component
{
    public $school_name = '';
    public $school_type_id = '';
    public $academic_level_id = '';
    public $grading_system_id = '';
    public $locale = 'id';

    public function mount()
    {
        if (! Auth::user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $general = AppSetting::firstOrCreate(['key' => 'general'], ['value' => []]);
        $val = $general->value;

        $this->school_name = $val['school_name'] ?? '';
        $this->school_type_id = $val['school_type_id'] ?? '';
        $this->academic_level_id = $val['academic_level_id'] ?? '';
        $this->grading_system_id = $val['grading_system_id'] ?? '';
        $this->locale = $val['locale'] ?? app()->getLocale();
    }

    public function save()
    {
        if (! Auth::user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $data = $this->validate([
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

        Flux::toast('Pengaturan berhasil disimpan.');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.settings.index', [
            'types' => SchoolType::orderBy('name')->get(),
            'levels' => AcademicLevel::orderBy('name')->get(),
            'gradings' => GradingSystem::orderBy('name')->get(),
        ]);
    }
}
