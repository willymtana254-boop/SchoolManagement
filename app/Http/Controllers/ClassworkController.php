<?php

namespace App\Http\Controllers;

use App\Models\{Attendance, SchoolClass};
use Illuminate\Http\Request;

class ClassworkController extends Controller
{
    public function show(Request $request)
    {
        $class = SchoolClass::find($request->query('class'));
        $date = $request->query('date', today()->toDateString());
        $students = $class ? $class->students()->orderBy('name')->get() : collect();
        $present = Attendance::where('date', $date)->pluck('present','students_id');

        return view ('classwork',compact('class','date','students','present') + ['classes' => SchoolClass::orderBy('name')->get()]);
    }

    public function attendance(Request $request, SchoolClass $class)
    {
        $data = $request->validate(['date' => 'required|date_format:Y-m-d|before_or_equal:today','present' => 'array']);
        foreach ($class->students as $s) {
            Attendance::updateOrCreate(
                ['student_id' => $s->id,'date' => $data['date']],
                ['present' => isset($data['present'][$s->id])]
            );
        }
        return back()->with ('ok','Attendance saved.');
    }

    public function marks(Request $request, SchoolClass $class)
    {
        $data = $request->validate([
            'exam' => 'required|max:50','subject' => 'required|max:50',
            'score' => 'array', 'score.*' => 'nullable|integer|between:0,100',
        ]);
        foreach ($class->students as $s) {
            if(isset($data['score'][$s->id])) {
                $s->marks()->updateOrCreate(
                    ['exam' => $data['exam'], 'subject' => $data['subject']],
                    ['score' =>$data ['score'][$s->id]]
                );
            }
        }
        return back()->with('ok', 'Marks saved.');
    }
}