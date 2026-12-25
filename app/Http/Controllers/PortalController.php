<?php

namespace App\Http\Controllers;

use App\Models\{Attendance, Student, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Storage};

class PortalController extends Controller
{
    //A parent's children: matched on the last 9 digits of the phone number.
    private function childrenOf(User $user)
    {
        $digits = substr((string) $user->phone, -9);
        return strlen($digits) === 9
        ? Student::with('schoolClass')->where('guardian_phone','like',"%$digits")->get()
        : collect();
    }

    private function allow(Request $request, Student $student): void
    {
        abort_unless ($request->user()->role === 'admin' || $this->childrenOf($request->user())->cointains('id', $student->id),403);
    }

    public function children(Request $request, Student $student)
    {
        return view('children',['students' => $this->childrenOf($request->user())]);
    }
    
    public function report(Request $request,Student $student)
    {
        $this->allow($request, $student);
        $days = Attendance::where('student_id',$student->id);

        return view('students.print',[
            'student' => $student, 'card'  => false,
            'total'   => (clone $days)->count(), 'attended' => $days->where('present',true)->count(),
        ]);
    }

    public function idcard(Student $student)
    {
        return view('students.print',['student' => $student,'card' => true]);
    }

    public function photo(Request $request, string $file)
    {
        $path = "photo/$file";
        if ($request->user()->role !== 'admin') {
            abort_unless($this->childrenOf($request->user())->contains('photo',$path),403);
        }
        abort_unless(Storage::disk('local')->exists($path),404);
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        return $disk->response($path);
    }

    public function users()
    {
        return view('users',['users' => User::orderBy('name')->get()]);
    }

    public function addUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100', 'email' => 'required|email|unique:users',
            'password' => 'required|min:8','role' => 'required|in:admin,teacher,parent',
            'phone' => 'nullable|required_if:role,parent|regex:/^(?:\+?254|0)[17]\d{8}$/',
        ]);
        $data['password'] = Hash::make($data['password']);
        (new User)->forceFill($data)->save();
        return back()->with('ok', 'Account created.');
    }
}