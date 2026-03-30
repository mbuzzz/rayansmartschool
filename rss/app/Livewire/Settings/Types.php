<?php

namespace App\Livewire\Settings;

use App\Domain\Settings\Models\SchoolType;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Flux\Flux;

class Types extends Component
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
            'code' => ['required', 'string', 'max:50', 'unique:school_types,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        SchoolType::create([
            'code' => $this->code,
            'name' => $this->name,
        ]);

        $this->reset(['code', 'name']);
        
        Flux::toast('Tipe sekolah berhasil ditambahkan.');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $query = SchoolType::query();
        if ($this->search) {
            $query->where(function($q) {
                $q->where('code', 'like', "%{$this->search}%")
                  ->orWhere('name', 'like', "%{$this->search}%");
            });
        }

        return view('livewire.settings.types', [
            'types' => $query->orderBy('name')->paginate(10),
        ]);
    }
}
