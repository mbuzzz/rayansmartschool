<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Academic\Models\Subject;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        return response()->json(Subject::latest()->paginate(15));
    }

    public function store(Request $request)
    {
        if (! $request->user() || ! $request->user()->hasAnyRole(['Admin','Kurikulum'])) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:subjects,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $subject = Subject::create($data);
        return response()->json($subject, 201);
    }
}

