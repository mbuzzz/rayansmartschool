<?php

namespace App\Livewire\Departments;

use App\Domain\Academic\Models\Department;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Flux\Flux;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $sort = 'name';
    public $dir = 'asc';
    public $perPage = 10;

    // Form states
    public $code = '';
    public $name = '';
    public $metas = '';

    public function mount()
    {
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sort === $field) {
            $this->dir = $this->dir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $field;
            $this->dir = 'asc';
        }
    }

    public function save()
    {
        $validated = $this->validate([
            'code' => ['required', 'string', 'max:50', 'unique:departments,code'],
            'name' => ['required', 'string', 'max:255'],
            'metas' => ['nullable', 'string'],
        ], [
            'code.required' => 'Kode departemen wajib diisi.',
            'code.unique' => 'Kode departemen sudah terdaftar.',
            'name.required' => 'Nama departemen wajib diisi.',
        ]);

        $payload = [
            'code' => $validated['code'],
            'name' => $validated['name'],
            'metas' => null,
        ];

        if (!empty($validated['metas'])) {
            try {
                $payload['metas'] = json_decode($validated['metas'], true, flags: JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                $this->addError('metas', 'Format JSON tidak valid');
                return;
            }
        }

        Department::create($payload);

        $this->reset(['code', 'name', 'metas']);
        $this->resetPage();
        
        $this->dispatch('close-modal', 'create-department');
        Flux::toast('Departemen berhasil ditambahkan.');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $query = Department::query();

        if ($this->search !== '') {
            $query->where(function ($q) {
                $q->where('code', 'like', "%{$this->search}%")
                  ->orWhere('name', 'like', "%{$this->search}%");
            });
        }

        $departments = $query->orderBy($this->sort, $this->dir)->paginate($this->perPage);

        return view('livewire.departments.index', compact('departments'));
    }
}
