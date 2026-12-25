<?php

namespace App\Http\Controllers;

use App\Models\{Mark, SchoolClass};
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $class = SchoolClass::find($request->query('class'));
        $exams = $class
            ? Mark::whereIn('student_id', $class->students()->pluck('id'))->distinct()->orderBy('exam')->pluck('exam')
            : collect();

        $exam = $request->query('exam');
        if (!$exams->contains($exam)) {
            $exam = $exams->last();
        }

        $rows = collect();
        $subjects = collect();
        if ($exam !== null) {
            $rows = $class->students()->with(['marks' => fn ($q) => $q->where('exam', $exam)])->get()
                ->filter(fn ($s) => $s->marks->isNotEmpty())
                ->sortByDesc(fn ($s) => $s->marks->sum('score'))->values();
            $subjects = $rows->flatMap(fn ($row) => $row->marks)->pluck('subject')->unique()->sort()->values();
        }

        return view('results', compact('class', 'exams', 'exam', 'rows', 'subjects') + [
            'classes' => SchoolClass::orderBy('name')->get(),
        ]);
    }
}