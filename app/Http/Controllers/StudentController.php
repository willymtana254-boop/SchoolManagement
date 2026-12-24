<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $students = Student::with('schoolClass')
            ->when($q, fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%$q%")
                ->orWhere('admission_no', 'like', "$q%")))
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('students.index', compact('students', 'q'));
    }

    public function create()
    {
        return $this->form(new Student);
    }

    public function edit(Student $student)
    {
        return $this->form($student);
    }

    private function form(Student $student)
    {
        return view('form', ['student' => $student, 'classes' => SchoolClass::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $student = Student::create($this->rules($request));

        return redirect()->route('students.show', $student)->with('ok', 'Student admitted.');
    }

    public function update(Request $request, Student $student)
    {
        $student->update($this->rules($request, $student));

        return redirect()->route('students.show', $student)->with('ok', 'Student updated.');
    }

    private function rules(Request $request, ?Student $student = null): array
    {
        $data = $request->validate([
            'admission_no' => ['required', 'max:30', Rule::unique('students')->ignore($student)],
            'name' => 'required|max:100',
            'school_class_id' => 'required|exists:school_classes,id',
            'guardian_phone' => ['required', 'regex:/^(?:\+?254|0)[17]\d{8}$/'],
            'gender' => ['nullable', 'in:male,female'],
            'photo'  => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'local');
        }

        return $data;
    }

    public function show(Student $student)
    {
        $student->load('schoolClass', 'payments', 'marks');

        return view('show', compact('student'));
    }

    public function pay(Request $request, Student $student)
    {
        $student->payments()->create($request->validate([
            'amount' => 'required|integer|min:1',
            'reference' => 'required|max:30|unique:payments',
        ]));

        return back()->with('ok', 'Payment recorded.');
    }

    public function mark(Request $request, Student $student)
    {
        $data = $request->validate([
            'subject' => 'required|max:50',
            'exam' => 'required|max:50',
            'score' => 'required|integer|between:0,100',
        ]);
        $student->marks()->updateOrCreate(
            ['subject' => $data['subject'], 'exam' => $data['exam']],
            ['score' => $data['score']]
        );

        return back()->with('ok','Mark saved.');
    }
}
