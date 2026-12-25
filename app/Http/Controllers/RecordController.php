<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Expense;
use App\Models\Notice;
use App\Models\Teacher;
use Illuminate\Http\Request;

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

    public function type(Request $request): array
    {
        $type = $request->segment(1);

        return [$type, ...self::TYPES[$type]];
    }

    public function index(Request $request)
    {
        [$type,$model, $fields] = $this->type($request);
        $archived = $request->boolean('archived');

        return view('records', [
            'type' => $type, 'fields' => $fields, 'archived' => $archived,
            'rows' => ($archived ? $model::onlyTrashed() : $model::query())->latest('id')->get(),
            'edit' => $model::find($request->query('edit')),
        ]);
    }

    public function save(Request $request, ?int $id = null)
    {
        [$type,$model,$fields] = $this->type($request);
        $rules = array_map(fn ($f) => $f[2], $fields);
        if ($type === 'teachers') {
            $rules['photo'] = 'nullable|image|max:2048';
        }
        $data = $request->validate($rules);
        if (isset($data['photo']) && $data['photo']->isValid()) {
            $data['photo'] = $data['photo']->store('photo', 'local');
        }
        $id ? $model::findOrFail($id)->update($data) : $model::create($data);

        return redirect("/$type")->with('ok', 'Saved.');
    }

    public function toggle(Request $request, int $id)
    {
        [, $model] = $this->type($request);
        $row = $model::withTrashed()->findOrFail($id);
        $row->trashed() ? $row->restore() : $row->delete();

        return back()->with('ok', 'Updated.');
    }
}
