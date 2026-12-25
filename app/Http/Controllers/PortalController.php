<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PortalController extends Controller
{
    // A parent's children: matched on the last 9 digits of the phone number.
    private function childrenOf(User $user)
    {
        $digits = substr((string) $user->phone, -9);

        return strlen($digits) === 9
        ? Student::with('schoolClass')->where('guardian_phone', 'like', "%$digits")->get()
        : collect();
    }

    private function allow(Request $request, Student $student): void
    {
        abort_unless(
            $request->user()->role === 'admin'
                || $this->childrenOf($request->user())->contains('id', $student->id),
            403
        );
    }

    public function children(Request $request)
    {
        return view('children', ['students' => $this->childrenOf($request->user())]);
    }

    public function report(Request $request, Student $student)
    {
        $this->allow($request, $student);
        $student->load(['schoolClass', 'marks']);
        $days = Attendance::where('student_id', $student->id);

        return view('print', [
            'student' => $student, 'card' => false,
            'total' => (clone $days)->count(), 'attended' => $days->where('present', true)->count(),
        ]);
    }

    public function idcard(Student $student)
    {
        $student->load('schoolClass');

        return view('print', ['student' => $student, 'card' => true]);
    }

    public function photo(Request $request, string $file)
    {
        $paths = ["photo/$file", "photos/$file"];
        if ($request->user()->role !== 'admin') {
            abort_unless(
                $this->childrenOf($request->user())->contains(
                    fn (Student $student) => $student->photo && basename($student->photo) === $file
                ),
                403
            );
        }
        $path = collect($paths)->first(fn (string $path) => Storage::disk('local')->exists($path));
        abort_unless($path, 404);
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        return $disk->response($path);
    }

    public function users()
    {
        return view('users', ['users' => User::orderBy('name')->get()]);
    }

    public function addUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100', 'email' => 'required|email|unique:users',
            'password' => 'required|min:8', 'role' => 'required|in:admin,teacher,parent',
            'phone' => 'nullable|required_if:role,parent|regex:/^(?:\+?254|0)[17]\d{8}$/',
        ]);
        $data['password'] = Hash::make($data['password']);
        (new User)->forceFill($data)->save();

        return back()->with('ok', 'Account created.');
    }
}
