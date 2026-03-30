<?php

namespace App\Livewire\Settings;

use App\Domain\Settings\Models\AcademicLevel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Flux\Flux;

class Levels extends Component
{
    use WithPagination;

    public $search = '';
    public $code = '';
    public $name = '';

    public function mount()
    {
        if (! Auth::user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function save()
    {
        if (! Auth::user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $this->validate([
            'code' => ['required', 'string', 'max:50', 'unique:academic_levels,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        AcademicLevel::create([
            'code' => $this->code,
            'name' => $this->name,
        ]);

        $this->reset(['code', 'name']);
        
        Flux::toast('Tingkat akademik berhasil ditambahkan.');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $query = AcademicLevel::query();
        if ($this->search) {
            $query->where(function($q) {
                $q->where('code', 'like', "%{$this->search}%")
                  ->orWhere('name', 'like', "%{$this->search}%");
            });
        }

        return view('livewire.settings.levels', [
            'levels' => $query->orderBy('name')->paginate(10),
        ]);
    }
}
