<?php

namespace App\Http\Controllers;

use App\Models\{Event, Expense, Notice, Teacher};
use Illuminate\Http\Request;

// One controller for the four simple "add and list" pages.
class RecordController extends Controller
{
    private const TYPES = [
        'teachers' => [Teacher::class, [
            'name' => ['Full name', 'text', 'required|max:100'],
            'phone' => ['Phone', 'text', 'required|max:15'],
            'subject' => ['Subject', 'text', 'required|max:50'],
        ]],
        'expenses' => [Expense::class, [
            'description' => ['Description', 'text', 'required|max:150'],
            'amount' => ['Amount (KES)', 'number', 'required|integer|min:1'],
            'spent_on' => ['Date spent', 'date', 'required|date'],
        ]],
        'notices' => [Notice::class, [
            'title' => ['Notice', 'text', 'required|max:200'],
        ]],
        'events' => [Event::class, [
            'title' => ['Event', 'text', 'required|max:150'],
            'event_date' => ['Event date', 'date', 'required|date'],
        ]],
    ];
    
    public function photo(Request $request,Teacher $teacher)
    {
        $request->validate(['photo' => 'required|image|max:2048']);
        $teacher->update(['photo' => $request->file('photo')->store('photos','local')]);

        return back()->with('ok','Photo saved.');
    }

    public function index(Request $request)
    {
        $type = $request->segment(1);
        [$model, $fields] = self::TYPES[$type];

        return view('records', ['type' => $type, 'fields' => $fields, 'rows' => $model::latest('id')->get()]);
    }

    public function store(Request $request)
    {
        [$model, $fields] = self::TYPES[$request->segment(1)];
        $rules = array_map(fn ($f) => $f[2], $fields);
        if ($model === Teacher::class) {
            $rules['photo'] = 'nullable|image|max:2048';
        }
        
        $data = $request->validate($rules);
        if(isset($data['photo'])) {
            $data['photo'] = $data['photo']->store('photos','local');
        }
        $model::create($data);
       
        return back()->with('ok', 'Saved.');
    }
}