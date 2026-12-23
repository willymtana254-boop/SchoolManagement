<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        return view('classes', ['classes' => SchoolClass::withCount('students')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        SchoolClass::create($request->validate([
            'name' => 'required|max:50|unique:school_classes',
            'fee' => 'required|integer|min:0',
        ]));

        return back()->with('ok', 'Class added.');
    }
}
