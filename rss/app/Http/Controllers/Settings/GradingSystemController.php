<?php

namespace App\Http\Controllers\Settings;

use App\Domain\Settings\Models\GradingSystem;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GradingSystemController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $search = trim((string) $request->get('search', ''));
        $query = GradingSystem::query();
        if ($search !== '') {
            $query->where('code', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%");
        }
        $gradings = $query->orderBy('name')->paginate(10)->withQueryString();
        return view('settings.grading.index', compact('gradings', 'search'));
    }

    public function store(Request $request)
    {
        if (! $request->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $data = $request->validate([
            'code' => ['required','string','max:50','unique:grading_systems,code'],
            'name' => ['required','string','max:255'],
            'schema' => ['nullable'],
        ]);

        $payload = [
            'code' => $data['code'],
            'name' => $data['name'],
            'schema' => null,
        ];

        if (! empty($data['schema'])) {
            try {
                $payload['schema'] = json_decode($data['schema'], true, flags: JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                return back()
                    ->withErrors(['schema' => 'Format JSON tidak valid'])
                    ->withInput();
            }
        }

        GradingSystem::create($payload);
        return back()->with('status', 'Sistem penilaian ditambahkan.');
    }
}
