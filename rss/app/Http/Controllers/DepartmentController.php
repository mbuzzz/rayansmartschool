<?php

namespace App\Http\Controllers;

use App\Domain\Academic\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $sort = in_array($request->get('sort'), ['code', 'name']) ? $request->get('sort') : 'name';
        $dir = $request->get('dir') === 'desc' ? 'desc' : 'asc';
        $perPage = (int) ($request->get('per_page', 10));
        if (! in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 10;
        }

        $query = Department::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $departments = $query->orderBy($sort, $dir)->paginate($perPage)->withQueryString();

        return view('departments.index', compact('departments', 'search', 'sort', 'dir', 'perPage'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:departments,code'],
            'name' => ['required', 'string', 'max:255'],
            'metas' => ['nullable'],
        ]);

        $payload = [
            'code' => $validated['code'],
            'name' => $validated['name'],
            'metas' => null,
        ];

        if (! empty($validated['metas'])) {
            try {
                $payload['metas'] = json_decode($validated['metas'], true, flags: JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                return back()
                    ->withErrors(['metas' => 'Format JSON tidak valid'])
                    ->withInput();
            }
        }

        Department::create($payload);

        return redirect()->route('departments.index')->with('status', 'Department created.');
    }
}
