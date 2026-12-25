<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Expense;
use App\Models\Notice;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        // Fees and expenses for the last three months.
        $months = collect([2, 1, 0])->map(function ($i) {
            $m = now()->startOfMonth()->subMonths($i);

            return [
                'label' => $m->format('M'),
                'fees' => (int) Payment::whereYear('created_at', $m->year)->whereMonth('created_at', $m->month)->sum('amount'),
                'expenses' => (int) Expense::whereYear('spent_on', $m->year)->whereMonth('spent_on', $m->month)->sum('amount'),
            ];
        });

        return view('dashboard', [
            'cards' => [
                'Students' => number_format(Student::count()),
                'Teachers' => number_format(Teacher::count()),
                'Parents' => number_format(Student::distinct()->count('guardian_phone')),
                'Fees collected' => 'KES '.number_format(Payment::sum('amount')),
            ],
            'months' => $months,
            'max' => max(1, $months->max('fees'), $months->max('expenses')),
            'male' => Student::where('gender', 'male')->count(),
            'female' => Student::where('gender', 'female')->count(),
            'notices' => Notice::latest('id')->take(4)->get(),
            'events' => Event::whereDate('event_date', '>=', today())->orderBy('event_date')->take(5)->get(),
        ]);
    }
}
