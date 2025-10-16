<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use App\Http\Resources\WorkerResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class WorkerController extends Controller
{
    public function index(Request $request)
    {
        $query = Worker::with('expenses');

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->has('job_type')) {
            $query->where('job_type', $request->get('job_type'));
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $workers = $query->orderBy('name')
            ->paginate($request->get('per_page', 15));

        return view('workers.index', compact('workers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'job_type' => 'required|in:carpenter,blacksmith,upholsterer,tailor,painter,helper',
            'daily_wage' => 'required|numeric|min:0',
            'working_days' => 'required|integer|min:1|max:31',
            'hire_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $worker = Worker::create($validated);

        return redirect()->route('workers.index')->with('success', 'تم إضافة العامل بنجاح');
    }

    public function show(Worker $worker)
    {
        $worker->load(['expenses' => function($query) {
            $query->orderBy('expense_date', 'desc');
        }]);

        return view('workers.show', compact('worker'));
    }

    public function edit(Worker $worker)
    {
        return view('workers.edit', compact('worker'));
    }

    public function update(Request $request, Worker $worker)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'job_type' => 'required|in:carpenter,blacksmith,upholsterer,tailor,painter,helper',
            'daily_wage' => 'required|numeric|min:0',
            'working_days' => 'required|integer|min:1|max:31',
            'hire_date' => 'required|date',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $worker->update($validated);

        return redirect()->route('workers.show', $worker)->with('success', 'تم تحديث بيانات العامل بنجاح');
    }

    public function destroy(Worker $worker)
    {
        if ($worker->expenses()->count() > 0) {
            return redirect()->route('workers.index')->with('error', 'لا يمكن حذف العامل لوجود مصروفات مرتبطة به');
        }

        $worker->delete();

        return redirect()->route('workers.index')->with('success', 'تم حذف العامل بنجاح');
    }

    public function getWorkerAttendance(Worker $worker, Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $expenses = $worker->expenses()
            ->where('category', 'wages')
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->orderBy('expense_date')
            ->get();

        $totalWages = $expenses->sum('amount');
        $workingDays = $expenses->count();

        $summary = [
            'working_days' => $workingDays,
            'total_wages' => $totalWages,
            'avg_daily_wage' => $workingDays > 0 ? $totalWages / $workingDays : 0
        ];

        return view('workers.attendance', compact('worker', 'expenses', 'summary', 'month', 'year'));
    }

    public function calculateMonthlyWages(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $workers = Worker::with(['expenses' => function($query) use ($month, $year) {
            $query->where('category', 'wages')
                  ->whereMonth('expense_date', $month)
                  ->whereYear('expense_date', $year);
        }])->get();

        $monthlyData = $workers->map(function($worker) {
            $totalWages = $worker->expenses->sum('amount');
            $workingDays = $worker->expenses->count();
            
            return [
                'worker' => $worker,
                'total_wages' => $totalWages,
                'working_days' => $workingDays,
                'avg_daily_wage' => $workingDays > 0 ? $totalWages / $workingDays : 0
            ];
        });

        $totalWages = $monthlyData->sum('total_wages');
        $totalWorkingDays = $monthlyData->sum('working_days');

        return view('workers.monthly-wages', compact('monthlyData', 'totalWages', 'totalWorkingDays', 'month', 'year'));
    }
}
