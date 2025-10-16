<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Purchase;
use App\Models\Worker;
use App\Models\WorkerHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with all necessary data
     */
    public function index()
    {
        // Get current date and month start
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();
        $yearStart = Carbon::now()->startOfYear();

        // Calculate statistics
        $stats = $this->calculateStatistics($today, $monthStart);

        // Get recent data
        $recent_orders = $this->getRecentOrders();
        $recent_expenses = $this->getRecentExpenses();

        // Get chart data
        $chart_data = $this->getChartData($monthStart, $yearStart);

        // Check for incomplete work warnings
        $incomplete_work = $this->checkIncompleteWork();

        // Add warning to session if there's incomplete work
        if (!empty($incomplete_work)) {
            session()->flash('warning', 'يوجد أعمال غير مكتملة تحتاج إلى متابعة');
            session()->flash('incomplete_work', $incomplete_work);
        }

        return view('dashboard', compact(
            'stats',
            'recent_orders',
            'recent_expenses',
            'chart_data'
        ));
    }

    /**
     * Calculate dashboard statistics
     */
    private function calculateStatistics($today, $monthStart)
    {
        // Calculate monthly revenue from payments made this month
        $monthlyRevenue = Payment::whereDate('payment_date', '>=', $monthStart)
            ->whereDate('payment_date', '<=', $today)
            ->sum('amount');

        // Calculate worker costs
        $monthlyWorkerCosts = WorkerHour::whereDate('work_date', '>=', $monthStart)
            ->whereDate('work_date', '<=', $today)
            ->sum('total_amount');

        $totalWorkerCosts = WorkerHour::sum('total_amount');

        // Calculate expenses including worker costs
        $monthlyExpenses = Expense::whereDate('expense_date', '>=', $monthStart)->sum('amount');
        $totalExpenses = Expense::sum('amount');

        $monthlyExpensesWithWorkers = $monthlyExpenses + $monthlyWorkerCosts;
        $totalExpensesWithWorkers = $totalExpenses + $totalWorkerCosts;

        return [
            'total_orders' => Order::count(),
            'monthly_revenue' => $monthlyRevenue,
            'in_production' => Order::where('status', 'in_production')->count(),
            'outstanding_amount' => Order::whereIn('status', ['in_production', 'ready_for_delivery'])
                ->sum(DB::raw('total_amount - paid_amount')),
            'total_clients' => Client::where('is_active', true)->count(),
            'total_workers' => Worker::where('is_active', true)->count(),
            'monthly_expenses' => $monthlyExpensesWithWorkers,
            'ready_for_delivery' => Order::where('status', 'ready_for_delivery')->count(),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'total_revenue' => Order::where('status', 'delivered')->sum('paid_amount'),
            'total_expenses' => $totalExpensesWithWorkers,
            'net_profit' => Order::where('status', 'delivered')->sum('paid_amount') - $totalExpensesWithWorkers
        ];
    }

    /**
     * Get recent orders for dashboard display
     */
    private function getRecentOrders($limit = 5)
    {
        return Order::with(['client'])
            ->latest()
            ->limit($limit)
            ->get()
            ->map(function ($order) {
                $order->status_name = $this->getOrderStatusName($order->status);
                return $order;
            });
    }

    /**
     * Get recent expenses for dashboard display
     */
    private function getRecentExpenses($limit = 5)
    {
        return Expense::latest('expense_date')
            ->limit($limit)
            ->get()
            ->map(function ($expense) {
                $expense->category_name = $this->getExpenseCategoryName($expense->category);
                return $expense;
            });
    }

    /**
     * Get chart data for dashboard visualizations
     */
    private function getChartData($monthStart, $yearStart)
    {
        // Revenue data for all 12 months of current year
        $revenueData = [];
        $expenseData = [];
        $months = [];
        $currentYear = Carbon::now()->year;

        // Loop through all 12 months of the current year
        for ($month = 1; $month <= 12; $month++) {
            $monthDate = Carbon::create($currentYear, $month, 1);
            $monthName = $monthDate->locale('ar')->format('F');
            $months[] = $monthName;

            // Calculate revenue for this month (from all orders with paid amounts)
            $revenue = Order::whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $month)
                ->where('paid_amount', '>', 0)
                ->sum('paid_amount');

            // Calculate expenses for this month (including worker costs)
            $expenses = Expense::whereYear('expense_date', $currentYear)
                ->whereMonth('expense_date', $month)
                ->sum('amount');
            
            $workerCosts = WorkerHour::whereYear('work_date', $currentYear)
                ->whereMonth('work_date', $month)
                ->sum('total_amount');
            
            $totalExpenses = $expenses + $workerCosts;

            $revenueData[] = (float) $revenue;
            $expenseData[] = (float) $totalExpenses;
        }

        // Order status distribution
        $orderStatusData = [
            Order::where('status', 'in_production')->count(),
            Order::where('status', 'ready_for_delivery')->count(),
            Order::where('status', 'delivered')->count()
        ];

        return [
            'revenue' => $revenueData,
            'expenses' => $expenseData,
            'revenue_labels' => $months,
            'order_status' => $orderStatusData
        ];
    }

    /**
     * Check for incomplete work that needs attention
     */
    private function checkIncompleteWork()
    {
        $incomplete = [];

        // Check for overdue orders
        $overdueOrders = Order::where('status', 'in_production')
            ->where('delivery_date', '<', Carbon::today())
            ->count();

        if ($overdueOrders > 0) {
            $incomplete['overdue_orders'] = [
                'count' => $overdueOrders,
                'message' => "يوجد {$overdueOrders} طلب متأخر عن موعد التسليم"
            ];
        }

        // Check for orders ready for delivery
        $readyOrders = Order::where('status', 'ready_for_delivery')->count();
        if ($readyOrders > 0) {
            $incomplete['ready_orders'] = [
                'count' => $readyOrders,
                'message' => "يوجد {$readyOrders} طلب جاهز للتسليم"
            ];
        }

        // Check for unpaid orders
        $unpaidOrders = Order::whereRaw('paid_amount < total_amount')
            ->where('status', '!=', 'cancelled')
            ->count();

        if ($unpaidOrders > 0) {
            $incomplete['unpaid_orders'] = [
                'count' => $unpaidOrders,
                'message' => "يوجد {$unpaidOrders} طلب بمبالغ غير مدفوعة بالكامل"
            ];
        }

        return $incomplete;
    }

    /**
     * Get order status name in Arabic
     */
    private function getOrderStatusName($status)
    {
        $statuses = [
            'pending' => 'في الانتظار',
            'confirmed' => 'مؤكد',
            'in_production' => 'تحت الإنتاج',
            'ready_for_delivery' => 'جاهز للتسليم',
            'delivered' => 'تم التسليم',
            'cancelled' => 'ملغي'
        ];

        return $statuses[$status] ?? $status;
    }

    /**
     * Get expense category name in Arabic
     */
    private function getExpenseCategoryName($category)
    {
        $categories = [
            'materials' => 'مواد خام',
            'labor' => 'عمالة',
            'utilities' => 'مرافق',
            'maintenance' => 'صيانة',
            'transportation' => 'نقل',
            'marketing' => 'تسويق',
            'administrative' => 'إدارية',
            'other' => 'أخرى'
        ];

        return $categories[$category] ?? $category;
    }

    /**
     * Get dashboard summary data for API calls
     */
    public function getSummary()
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        $stats = $this->calculateStatistics($today, $monthStart);
        $chart_data = $this->getChartData($monthStart, Carbon::now()->startOfYear());

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $stats,
                'chart_data' => $chart_data,
                'last_updated' => Carbon::now()->format('Y-m-d H:i:s')
            ]
        ]);
    }
}