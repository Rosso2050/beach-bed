<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Http\Resources\ExpenseResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $query = Expense::with(['order', 'worker']);

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('receipt_number', 'like', "%{$search}%");
            });
        }

        if ($request->has('category')) {
            $query->where('category', $request->get('category'));
        }

        if ($request->has('order_id')) {
            $query->where('order_id', $request->get('order_id'));
        }

        if ($request->has('worker_id')) {
            $query->where('worker_id', $request->get('worker_id'));
        }

        if ($request->has('date_from')) {
            $query->whereDate('expense_date', '>=', $request->get('date_from'));
        }

        if ($request->has('date_to')) {
            $query->whereDate('expense_date', '<=', $request->get('date_to'));
        }

        $expenses = $query->orderBy('expense_date', 'desc')
            ->paginate($request->get('per_page', 15));

        // Calculate statistics for the top 4 boxes
        $allExpenses = Expense::all();
        $stats = [
            'total_amount' => $allExpenses->sum('amount'),
            'wages_amount' => $allExpenses->where('category', 'wages')->sum('amount'),
            'monthly_amount' => Expense::whereMonth('expense_date', now()->month)
                ->whereYear('expense_date', now()->year)
                ->sum('amount'),
            'total_count' => $allExpenses->count()
        ];

        // Get workers for the filter dropdown
        $workers = \App\Models\Worker::where('is_active', true)->orderBy('name')->get();

        return view('expenses.index', compact('expenses', 'workers', 'stats'));
    }

    /**
     * Show the form for creating a new expense.
     */
    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:wages,transportation,electricity,water,telephone,materials,maintenance,other',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'order_id' => 'nullable|exists:orders,id',
            'worker_id' => 'nullable|exists:workers,id',
            'receipt_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $expense = Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'تم إضافة المصروف بنجاح');
    }

    public function show(Expense $expense)
    {
        $expense->load(['order', 'worker']);

        return view('expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified expense.
     */
    public function edit(Expense $expense)
    {
        $expense->load(['order', 'worker']);
        
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'category' => 'required|in:wages,transportation,electricity,water,telephone,materials,maintenance,other',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'order_id' => 'nullable|exists:orders,id',
            'worker_id' => 'nullable|exists:workers,id',
            'receipt_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.show', $expense)->with('success', 'تم تحديث المصروف بنجاح');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'تم حذف المصروف بنجاح');
    }

    public function getExpensesByCategory(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $expensesByCategory = Expense::selectRaw('
            category,
            COUNT(*) as count,
            SUM(amount) as total_amount,
            AVG(amount) as avg_amount
        ')
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->groupBy('category')
            ->get()
            ->map(function($expense) {
                return [
                    'category' => $expense->category,
                    'count' => $expense->count,
                    'total_amount' => $expense->total_amount,
                    'avg_amount' => $expense->avg_amount
                ];
            });

        $dateRange = null;
        if ($request->has('start_date') || $request->has('end_date')) {
            $dateRange = "من {$startDate} إلى {$endDate}";
        }

        return view('expenses.by-category', compact('expensesByCategory', 'dateRange'));
    }

    public function getMonthlyExpenses(Request $request)
    {
        $year = $request->get('year', now()->year);

        $expenses = Expense::selectRaw('
            MONTH(expense_date) as month,
            category,
            SUM(amount) as total_amount
        ')
            ->whereYear('expense_date', $year)
            ->groupBy('month', 'category')
            ->orderBy('month')
            ->get()
            ->groupBy('month');

        return view('expenses.monthly', compact('expenses', 'year'));
    }
}
