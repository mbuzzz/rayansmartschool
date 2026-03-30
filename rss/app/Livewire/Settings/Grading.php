<?php

namespace App\Livewire\Settings;

use App\Domain\Settings\Models\GradingSystem;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Flux\Flux;

class Grading extends Component
{
    use WithPagination;

    public $search = '';
    public $code = '';
    public $name = '';
    public $schema = '';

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

    public function formatJson()
    {
        try {
            if (!empty($this->schema)) {
                $this->schema = json_encode(json_decode($this->schema, true, flags: JSON_THROW_ON_ERROR), JSON_PRETTY_PRINT);
            }
            $this->resetValidation('schema');
        } catch (\JsonException $e) {
            $this->addError('schema', 'Format JSON tidak valid');
        }
    }

    public function save()
    {
        if (! Auth::user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $this->validate([
            'code' => ['required', 'string', 'max:50', 'unique:grading_systems,code'],
            'name' => ['required', 'string', 'max:255'],
            'schema' => ['required', 'string'],
        ]);

        try {
            $schemaData = json_decode($this->schema, true, flags: JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            $this->addError('schema', 'Format JSON tidak valid');
            return;
        }

        GradingSystem::create([
            'code' => $this->code,
            'name' => $this->name,
            'schema' => $schemaData,
        ]);

        $this->reset(['code', 'name', 'schema']);
        
        Flux::toast('Sistem penilaian berhasil ditambahkan.');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $query = GradingSystem::query();
        if ($this->search) {
            $query->where(function($q) {
                $q->where('code', 'like', "%{$this->search}%")
                  ->orWhere('name', 'like', "%{$this->search}%");
            });
        }

        return view('livewire.settings.grading', [
            'gradings' => $query->orderBy('name')->paginate(10),
        ]);
    }
}
