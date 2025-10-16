<?php

namespace App\Http\Controllers;

use App\Models\Worker;
use App\Models\WorkerHour;
use Illuminate\Http\Request;
use Carbon\Carbon;

class WorkerHourController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $workerId = $request->get('worker_id');

        $query = WorkerHour::with('worker')
            ->whereMonth('work_date', $month)
            ->whereYear('work_date', $year);

        if ($workerId) {
            $query->where('worker_id', $workerId);
        }

        $workerHours = $query->orderBy('work_date', 'desc')->paginate(20);
        $workers = Worker::where('is_active', true)->get();

        return view('worker-hours.index', compact('workerHours', 'workers', 'month', 'year', 'workerId'));
    }

    public function create(Request $request)
    {
        $workers = Worker::where('is_active', true)->get();
        $selectedWorker = $request->get('worker_id');
        $selectedDate = $request->get('date', now()->format('Y-m-d'));

        return view('worker-hours.create', compact('workers', 'selectedWorker', 'selectedDate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'work_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'hours_worked' => 'nullable|numeric|min:0|max:24',
            'hourly_rate' => 'nullable|numeric|min:0',
            'status' => 'required|in:present,absent,partial',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Check if record already exists for this worker and date
        $existing = WorkerHour::where('worker_id', $validated['worker_id'])
            ->where('work_date', $validated['work_date'])
            ->first();

        if ($existing) {
            return redirect()->back()->withErrors(['work_date' => 'يوجد بالفعل سجل لهذا العامل في هذا التاريخ']);
        }

        // Get worker for hourly rate calculation if not provided
        if (!isset($validated['hourly_rate'])) {
            $worker = Worker::find($validated['worker_id']);
            $validated['hourly_rate'] = $worker->daily_wage / 8; // Default to daily wage / 8 hours
        }

        WorkerHour::create($validated);

        return redirect()->route('worker-hours.index')->with('success', 'تم إضافة ساعات العمل بنجاح');
    }

    public function show(WorkerHour $workerHour)
    {
        return view('worker-hours.show', compact('workerHour'));
    }

    public function edit(WorkerHour $workerHour)
    {
        $workers = Worker::where('is_active', true)->get();
        return view('worker-hours.edit', compact('workerHour', 'workers'));
    }

    public function update(Request $request, WorkerHour $workerHour)
    {
        $validated = $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'work_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'hours_worked' => 'nullable|numeric|min:0|max:24',
            'hourly_rate' => 'nullable|numeric|min:0',
            'status' => 'required|in:present,absent,partial',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Check if record already exists for this worker and date (excluding current record)
        $existing = WorkerHour::where('worker_id', $validated['worker_id'])
            ->where('work_date', $validated['work_date'])
            ->where('id', '!=', $workerHour->id)
            ->first();

        if ($existing) {
            return redirect()->back()->withErrors(['work_date' => 'يوجد بالفعل سجل لهذا العامل في هذا التاريخ']);
        }

        $workerHour->update($validated);

        return redirect()->route('worker-hours.index')->with('success', 'تم تحديث ساعات العمل بنجاح');
    }

    public function destroy(WorkerHour $workerHour)
    {
        $workerHour->delete();
        return redirect()->route('worker-hours.index')->with('success', 'تم حذف سجل ساعات العمل بنجاح');
    }

    public function bulkCreate(Request $request)
    {
        $workers = Worker::where('is_active', true)->get();
        $selectedDate = $request->get('date', now()->format('Y-m-d'));

        return view('worker-hours.bulk-create', compact('workers', 'selectedDate'));
    }

    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'work_date' => 'required|date',
            'workers' => 'required|array',
            'workers.*.worker_id' => 'required|exists:workers,id',
            'workers.*.status' => 'required|in:present,absent,partial',
            'workers.*.start_time' => 'nullable|date_format:H:i',
            'workers.*.end_time' => 'nullable|date_format:H:i',
            'workers.*.hours_worked' => 'nullable|numeric|min:0|max:24',
            'workers.*.hourly_rate' => 'nullable|numeric|min:0',
            'workers.*.notes' => 'nullable|string|max:500',
        ]);

        $created = 0;
        $errors = [];

        foreach ($validated['workers'] as $workerData) {
            // Skip if worker is marked as absent and no other data
            if ($workerData['status'] === 'absent' && 
                empty($workerData['start_time']) && 
                empty($workerData['end_time']) && 
                empty($workerData['hours_worked'])) {
                continue;
            }

            // Check if record already exists
            $existing = WorkerHour::where('worker_id', $workerData['worker_id'])
                ->where('work_date', $validated['work_date'])
                ->first();

            if ($existing) {
                $worker = Worker::find($workerData['worker_id']);
                $errors[] = "يوجد بالفعل سجل للعامل {$worker->name} في هذا التاريخ";
                continue;
            }

            // Get worker for hourly rate calculation
            $worker = Worker::find($workerData['worker_id']);
            $hourlyRate = $workerData['hourly_rate'] ?? ($worker->daily_wage / 8); // Default to daily wage / 8 hours

            WorkerHour::create([
                'worker_id' => $workerData['worker_id'],
                'work_date' => $validated['work_date'],
                'start_time' => $workerData['start_time'],
                'end_time' => $workerData['end_time'],
                'hours_worked' => $workerData['hours_worked'] ?? 0,
                'hourly_rate' => $hourlyRate,
                'status' => $workerData['status'],
                'notes' => $workerData['notes'],
            ]);

            $created++;
        }

        $message = "تم إضافة {$created} سجل بنجاح";
        if (!empty($errors)) {
            $message .= '. أخطاء: ' . implode(', ', $errors);
        }

        return redirect()->route('worker-hours.index')->with('success', $message);
    }
}