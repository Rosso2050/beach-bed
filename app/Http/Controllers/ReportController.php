<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Expense;
use App\Models\Worker;
use App\Models\WorkerHour;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function workerHours(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $workerId = $request->get('worker_id');

        // Get all workers for the filter dropdown
        $allWorkers = Worker::orderBy('name')->get();

        // Get workers with their tracked hours for the specified period
        $workersQuery = Worker::query();
        
        if ($workerId) {
            $workersQuery->where('id', $workerId);
        }

        $workers = $workersQuery->whereHas('workerHours', function($query) use ($month, $year) {
            $query->whereMonth('work_date', $month)
                  ->whereYear('work_date', $year);
        })->orderBy('name')->get();

        return view('reports.worker-hours', compact('workers', 'allWorkers', 'month', 'year', 'workerId'));
    }
    public function clientsReport(Request $request)
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $query = Client::with(['orders' => function($q) use ($dateFrom, $dateTo) {
            if ($dateFrom) $q->whereDate('created_at', '>=', $dateFrom);
            if ($dateTo) $q->whereDate('created_at', '<=', $dateTo);
        }]);

        $clients = $query->get()->map(function($client) {
            return [
                'client' => $client,
                'total_contracts' => $client->orders->sum('total_amount'),
                'paid_amount' => $client->orders->sum('paid_amount'),
                'outstanding_amount' => $client->orders->sum('total_amount') - $client->orders->sum('paid_amount'),
                'orders_count' => $client->orders->count(),
            ];
        });

        $summary = [
            'total_clients' => $clients->count(),
            'total_contracts_value' => $clients->sum('total_contracts'),
            'total_paid' => $clients->sum('paid_amount'),
            'total_outstanding' => $clients->sum('outstanding_amount'),
        ];

        return view('reports.clients', compact('clients', 'summary', 'dateFrom', 'dateTo'));
    }

    public function ordersReport(Request $request)
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $status = $request->get('status');

        $query = Order::with(['client', 'salesRep']);

        if ($dateFrom) $query->whereDate('created_at', '>=', $dateFrom);
        if ($dateTo) $query->whereDate('created_at', '<=', $dateTo);
        if ($status) $query->where('status', $status);

        $orders = $query->get();

        $statusSummary = Order::selectRaw('status, COUNT(*) as count, SUM(total_amount) as total_value')
            ->when($dateFrom, fn($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->groupBy('status')
            ->get();

        $summary = [
            'total_orders' => $orders->count(),
            'total_value' => $orders->sum('total_amount'),
            'total_paid' => $orders->sum('paid_amount'),
            'in_production' => $orders->where('status', 'in_production')->count(),
            'ready_for_delivery' => $orders->where('status', 'ready_for_delivery')->count(),
            'delivered' => $orders->where('status', 'delivered')->count(),
            'cancelled' => $orders->where('status', 'cancelled')->count(),
        ];

        return view('reports.orders', compact('orders', 'statusSummary', 'summary', 'dateFrom', 'dateTo', 'status'));
    }

    public function purchasesReport(Request $request)
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $materialType = $request->get('material_type');

        $query = Purchase::query();

        if ($dateFrom) $query->whereDate('purchase_date', '>=', $dateFrom);
        if ($dateTo) $query->whereDate('purchase_date', '<=', $dateTo);
        if ($materialType) $query->where('material_type', $materialType);

        $purchases = $query->get();

        $materialSummary = Purchase::selectRaw('
            material_type,
            COUNT(*) as count,
            SUM(quantity) as total_quantity,
            SUM(total_cost) as total_cost,
            AVG(unit_cost) as avg_unit_cost
        ')
            ->when($dateFrom, fn($q) => $q->whereDate('purchase_date', '>=', $dateFrom))
            ->when($dateTo, fn($q) => $q->whereDate('purchase_date', '<=', $dateTo))
            ->groupBy('material_type')
            ->get();

        $supplierSummary = Purchase::selectRaw('
            supplier_name,
            COUNT(*) as count,
            SUM(total_cost) as total_cost
        ')
            ->when($dateFrom, fn($q) => $q->whereDate('purchase_date', '>=', $dateFrom))
            ->when($dateTo, fn($q) => $q->whereDate('purchase_date', '<=', $dateTo))
            ->groupBy('supplier_name')
            ->orderBy('total_cost', 'desc')
            ->get();

        $summary = [
            'total_purchases' => $purchases->count(),
            'total_cost' => $purchases->sum('total_cost'),
            'total_quantity' => $purchases->sum('quantity'),
            'avg_unit_cost' => $purchases->avg('unit_cost'),
        ];

        return view('reports.purchases', compact('purchases', 'materialSummary', 'supplierSummary', 'summary', 'dateFrom', 'dateTo', 'materialType'));
    }

    public function expensesReport(Request $request)
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $category = $request->get('category');

        $query = Expense::with(['order', 'worker']);

        if ($dateFrom) $query->whereDate('expense_date', '>=', $dateFrom);
        if ($dateTo) $query->whereDate('expense_date', '<=', $dateTo);
        if ($category) $query->where('category', $category);

        $expenses = $query->get();

        $categorySummary = Expense::selectRaw('
            category,
            COUNT(*) as count,
            SUM(amount) as total_amount,
            AVG(amount) as avg_amount
        ')
            ->when($dateFrom, fn($q) => $q->whereDate('expense_date', '>=', $dateFrom))
            ->when($dateTo, fn($q) => $q->whereDate('expense_date', '<=', $dateTo))
            ->groupBy('category')
            ->get();

        $monthlySummary = Expense::selectRaw('
            YEAR(expense_date) as year,
            MONTH(expense_date) as month,
            SUM(amount) as total_amount
        ')
            ->when($dateFrom, fn($q) => $q->whereDate('expense_date', '>=', $dateFrom))
            ->when($dateTo, fn($q) => $q->whereDate('expense_date', '<=', $dateTo))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        $summary = [
            'total_expenses' => $expenses->count(),
            'total_amount' => $expenses->sum('amount'),
            'avg_expense' => $expenses->avg('amount'),
            'wages_total' => $expenses->where('category', 'wages')->sum('amount'),
            'transportation_total' => $expenses->where('category', 'transportation')->sum('amount'),
            'bills_total' => $expenses->whereIn('category', ['electricity', 'water', 'telephone'])->sum('amount'),
        ];

        return view('reports.expenses', compact('expenses', 'categorySummary', 'monthlySummary', 'summary', 'dateFrom', 'dateTo', 'category'));
    }

    public function profitLossReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth());
        $dateTo = $request->get('date_to', now()->endOfMonth());

        // Revenue (from delivered orders)
        $revenue = Order::where('status', 'delivered')
            ->whereDate('updated_at', '>=', $dateFrom)
            ->whereDate('updated_at', '<=', $dateTo)
            ->sum('paid_amount');

        // Expenses breakdown (operational expenses only)
        $expenses = Expense::whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->get();

        $operationalExpenses = $expenses->sum('total');

        // Purchases (materials cost)
        $materialsCost = Purchase::whereDate('purchase_date', '>=', $dateFrom)
            ->whereDate('purchase_date', '<=', $dateTo)
            ->sum('total_cost');

        // Worker costs (from worker hours)
        $workerCosts = WorkerHour::whereDate('work_date', '>=', $dateFrom)
            ->whereDate('work_date', '<=', $dateTo)
            ->sum('total_amount');

        // Calculate totals correctly
        $totalAllExpenses = $operationalExpenses + $materialsCost + $workerCosts;
        $netProfit = $revenue - $totalAllExpenses;
        $profitMargin = $revenue > 0 ? ($netProfit / $revenue) * 100 : 0;

        $data = [
            'revenue' => $revenue,
            'total_revenue' => $revenue,
            'orders_revenue' => $revenue,
            'other_income' => 0,
            'expenses_breakdown' => $expenses,
            'operational_expenses' => $operationalExpenses,
            'materials_cost' => $materialsCost,
            'total_purchases' => $materialsCost,
            'worker_expenses' => $workerCosts,
            'other_expenses' => 0,
            'total_all_expenses' => $totalAllExpenses,
            'gross_profit' => $revenue - $materialsCost,
            'operating_profit' => $revenue - $materialsCost - $operationalExpenses,
            'net_profit' => $netProfit,
            'profit_margin' => round($profitMargin, 2),
            'roi' => $totalAllExpenses > 0 ? round(($netProfit / $totalAllExpenses) * 100, 2) : 0,
        ];

        return view('reports.profit-loss', compact('data', 'dateFrom', 'dateTo'));
    }

    public function dashboardSummary()
    {
        $today = now();
        $thisMonth = $today->copy()->startOfMonth();

        // Orders summary
        $totalOrders = Order::count();
        $ordersThisMonth = Order::whereDate('created_at', '>=', $thisMonth)->count();
        $inProductionOrders = Order::where('status', 'in_production')->count();
        $readyForDeliveryOrders = Order::where('status', 'ready_for_delivery')->count();

        // Financial summary
        $totalRevenue = Order::where('status', 'delivered')->sum('paid_amount');
        $revenueThisMonth = Order::where('status', 'delivered')
            ->whereDate('updated_at', '>=', $thisMonth)
            ->sum('paid_amount');
        $totalOutstanding = Order::whereIn('status', ['in_production', 'ready_for_delivery'])
            ->sum(DB::raw('total_amount - paid_amount'));

        // Expenses summary (including worker costs)
        $totalExpenses = Expense::sum('amount');
        $expensesThisMonth = Expense::whereDate('expense_date', '>=', $thisMonth)->sum('amount');
        
        // Worker costs for this month
        $workerCostsThisMonth = WorkerHour::whereDate('work_date', '>=', $thisMonth)
            ->sum('total_amount');
        
        // Total expenses including worker costs
        $totalExpensesWithWorkers = $totalExpenses + WorkerHour::sum('total_amount');
        $expensesThisMonthWithWorkers = $expensesThisMonth + $workerCostsThisMonth;

        // Clients and Workers
        $totalClients = Client::where('is_active', true)->count();
        $totalWorkers = Worker::where('is_active', true)->count();

        $data = [
            'orders' => [
                'total' => $totalOrders,
                'this_month' => $ordersThisMonth,
                'in_production' => $inProductionOrders,
                'ready_for_delivery' => $readyForDeliveryOrders,
            ],
            'financial' => [
                'total_revenue' => $totalRevenue,
                'revenue_this_month' => $revenueThisMonth,
                'total_outstanding' => $totalOutstanding,
                'total_expenses' => $totalExpensesWithWorkers,
                'expenses_this_month' => $expensesThisMonthWithWorkers,
                'net_profit_this_month' => $revenueThisMonth - $expensesThisMonthWithWorkers,
            ],
            'resources' => [
                'total_clients' => $totalClients,
                'total_workers' => $totalWorkers,
            ]
        ];

        return view('reports.dashboard-summary', compact('data'));
    }

    public function incomeReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));
        $groupBy = $request->get('group_by', 'month'); // month, week, day

        // Get payments within date range
        $paymentsQuery = Payment::with(['order.client'])
            ->whereDate('payment_date', '>=', $dateFrom)
            ->whereDate('payment_date', '<=', $dateTo);

        $payments = $paymentsQuery->get();

        // Group payments by selected period
        $groupedPayments = [];
        $totalIncome = 0;

        foreach ($payments as $payment) {
            $totalIncome += $payment->amount;
            
            $key = match($groupBy) {
                'day' => $payment->payment_date->format('Y-m-d'),
                'week' => $payment->payment_date->format('Y-W'),
                'month' => $payment->payment_date->format('Y-m'),
                default => $payment->payment_date->format('Y-m')
            };

            if (!isset($groupedPayments[$key])) {
                $groupedPayments[$key] = [
                    'period' => $key,
                    'total_amount' => 0,
                    'payments_count' => 0,
                    'payments' => []
                ];
            }

            $groupedPayments[$key]['total_amount'] += $payment->amount;
            $groupedPayments[$key]['payments_count']++;
            $groupedPayments[$key]['payments'][] = $payment;
        }

        // Sort by period
        ksort($groupedPayments);

        // Calculate summary statistics
        $summary = [
            'total_income' => $totalIncome,
            'total_payments' => $payments->count(),
            'average_payment' => $payments->count() > 0 ? $totalIncome / $payments->count() : 0,
            'unique_orders' => $payments->pluck('order_id')->unique()->count(),
            'unique_clients' => $payments->pluck('order.client.id')->unique()->count(),
        ];

        return view('reports.income', compact(
            'groupedPayments', 
            'summary', 
            'dateFrom', 
            'dateTo', 
            'groupBy',
            'payments'
        ));
    }

    public function paymentsReport(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));
        $paymentMethod = $request->get('payment_method');
        $clientId = $request->get('client_id');
        $minAmount = $request->get('min_amount');

        // Build payments query
        $paymentsQuery = Payment::with(['order.client'])
            ->whereDate('payment_date', '>=', $dateFrom)
            ->whereDate('payment_date', '<=', $dateTo);

        if ($paymentMethod) {
            $paymentsQuery->where('payment_method', $paymentMethod);
        }

        if ($clientId) {
            $paymentsQuery->whereHas('order', function($q) use ($clientId) {
                $q->where('client_id', $clientId);
            });
        }

        if ($minAmount) {
            $paymentsQuery->where('amount', '>=', $minAmount);
        }

        $payments = $paymentsQuery->orderBy('payment_date', 'desc')->paginate(25);

        // Calculate summary statistics
        $allPayments = $paymentsQuery->get();
        $summary = [
            'total_amount' => $allPayments->sum('amount'),
            'total_payments' => $allPayments->count(),
            'average_payment' => $allPayments->count() > 0 ? $allPayments->sum('amount') / $allPayments->count() : 0,
            'unique_orders' => $allPayments->pluck('order_id')->unique()->count(),
            'unique_clients' => $allPayments->pluck('order.client.id')->unique()->count(),
            'max_payment' => $allPayments->max('amount') ?? 0,
        ];

        // Group payments by method
        $paymentsByMethod = $allPayments->groupBy('payment_method')->map(function($group) {
            return $group->sum('amount');
        })->toArray();

        // Group payments by month
        $monthlyPayments = $allPayments->groupBy(function($payment) {
            return $payment->payment_date->format('Y-m');
        })->map(function($group) {
            return $group->sum('amount');
        })->toArray();

        // Get all clients for filter
        $clients = Client::where('is_active', true)->orderBy('name')->get();

        return view('reports.payments', compact(
            'payments',
            'summary',
            'paymentsByMethod',
            'monthlyPayments',
            'clients',
            'dateFrom',
            'dateTo',
            'paymentMethod',
            'clientId',
            'minAmount'
        ));
    }
}
