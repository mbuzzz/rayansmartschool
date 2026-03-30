<?php

namespace App\Http\Controllers\Settings;

use App\Domain\Settings\Models\AcademicLevel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AcademicLevelController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $search = trim((string) $request->get('search', ''));
        $query = AcademicLevel::query();
        if ($search !== '') {
            $query->where('code', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%");
        }
        $levels = $query->orderBy('name')->paginate(10)->withQueryString();
        return view('settings.levels.index', compact('levels', 'search'));
    }

    public function store(Request $request)
    {
        if (! $request->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $data = $request->validate([
            'code' => ['required','string','max:50','unique:academic_levels,code'],
            'name' => ['required','string','max:255'],
        ]);
        AcademicLevel::create($data);
        return back()->with('status', 'Tingkat akademik ditambahkan.');
    }
}
