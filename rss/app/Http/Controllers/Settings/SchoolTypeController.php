<?php

namespace App\Http\Controllers\Settings;

use App\Domain\Settings\Models\SchoolType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SchoolTypeController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $search = trim((string) $request->get('search', ''));
        $query = SchoolType::query();
        if ($search !== '') {
            $query->where('code', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%");
        }
        $types = $query->orderBy('name')->paginate(10)->withQueryString();
        return view('settings.types.index', compact('types', 'search'));
    }

    public function store(Request $request)
    {
        if (! $request->user()->hasAnyRole(['Super Admin','Admin'])) {
            abort(403);
        }

        $data = $request->validate([
            'code' => ['required','string','max:50','unique:school_types,code'],
            'name' => ['required','string','max:255'],
        ]);
        SchoolType::create($data);
        return back()->with('status', 'Jenis sekolah ditambahkan.');
    }
}
