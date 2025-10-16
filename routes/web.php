<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\WorkerHourController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "web" middleware group. Enjoy building your API!
|
*/

// Authentication Routes
Auth::routes();

// Public routes - redirect guests to login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Protected routes (require authentication)
Route::middleware(['auth', 'check.incomplete.work'])->group(function () {

    // Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/home', function () {
        return redirect()->route('dashboard');
    })->name('home');

    // Clients Management (Web Routes)
    Route::resource('clients', ClientController::class);
    Route::get('clients/{client}/orders', [ClientController::class, 'getClientOrders'])->name('clients.orders');

    // Orders Management (Web Routes)
    Route::resource('orders', OrderController::class);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('api/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('api.orders.update-status');
    Route::post('orders/{order}/payment', [OrderController::class, 'addPayment'])->name('orders.add-payment');
    Route::get('orders/{order}/duplicate', [OrderController::class, 'duplicate'])->name('orders.duplicate');

    // Payments Management (Web Routes)
    Route::resource('payments', PaymentController::class);
    Route::get('orders/{order}/payments', [PaymentController::class, 'index'])->name('orders.payments');
    Route::get('payments/create/{order?}', [PaymentController::class, 'create'])->name('payments.create');

    // Purchases Management (Web Routes)
    Route::resource('purchases', PurchaseController::class);
    Route::patch('purchases/{purchase}/status', [PurchaseController::class, 'updateStatus'])->name('purchases.update-status');
    Route::get('inventory/report', [PurchaseController::class, 'getInventoryReport'])->name('inventory.report');

    // Expenses Management (Web Routes)
    Route::resource('expenses', ExpenseController::class);
    Route::get('expenses/category/summary', [ExpenseController::class, 'getExpensesByCategory'])->name('expenses.by-category');
    Route::get('expenses/monthly/{year?}', [ExpenseController::class, 'getMonthlyExpenses'])->name('expenses.monthly');

    // Workers Management (Web Routes)
    Route::resource('workers', WorkerController::class);
    Route::get('workers/{worker}/attendance', [WorkerController::class, 'getWorkerAttendance'])->name('workers.attendance');
    Route::get('workers/wages/calculate', [WorkerController::class, 'calculateMonthlyWages'])->name('workers.wages.calculate');

    // Worker Hours Management (Web Routes)
    Route::resource('worker-hours', WorkerHourController::class);
    Route::get('worker-hours/bulk/create', [WorkerHourController::class, 'bulkCreate'])->name('worker-hours.bulk-create');
    Route::post('worker-hours/bulk/store', [WorkerHourController::class, 'bulkStore'])->name('worker-hours.bulk-store');

    // Users Management (Admin only)
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });

    // Roles Management (Admin only)
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('roles', RoleController::class);
        Route::patch('roles/{role}/status', [RoleController::class, 'updateStatus'])->name('roles.update-status');
    });

    // Reports (Admin and Accountant only)
    Route::middleware(['role:admin,accountant'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/clients', [ReportController::class, 'clientsReport'])->name('reports.clients');
        Route::get('/reports/worker-hours', [ReportController::class, 'workerHours'])->name('reports.worker-hours');
        Route::get('reports/orders', [ReportController::class, 'ordersReport'])->name('reports.orders');
        Route::get('reports/income', [ReportController::class, 'incomeReport'])->name('reports.income');
        Route::get('reports/payments', [ReportController::class, 'paymentsReport'])->name('reports.payments');
        Route::get('reports/purchases', [ReportController::class, 'purchasesReport'])->name('reports.purchases');
        Route::get('reports/expenses', [ReportController::class, 'expensesReport'])->name('reports.expenses');
        Route::get('reports/profit-loss', [ReportController::class, 'profitLossReport'])->name('reports.profit-loss');
        Route::get('dashboard/summary', [ReportController::class, 'dashboardSummary'])->name('dashboard.summary');
    });

    // Role-specific routes
    Route::middleware(['role:admin'])->group(function () {
        // Admin-only routes (user management, system settings, etc.)
        Route::get('admin/users', function () {
            return view('admin.users.index');
        })->name('admin.users');
    });

    Route::middleware(['role:admin,sales_rep'])->group(function () {
        // Sales representatives can manage their own orders and clients
        Route::get('my-orders', function () {
            return view('orders.my-orders');
        })->name('my-orders');
    });

    // Lookup data endpoints (accessible to all authenticated users)
    Route::get('lookups/client-types', function () {
        return response()->json(\App\Models\Client::CLIENT_TYPES);
    })->name('lookups.client-types');

    Route::get('lookups/order-statuses', function () {
        return response()->json(\App\Models\Order::STATUSES);
    })->name('lookups.order-statuses');

    Route::get('lookups/material-types', function () {
        return response()->json(\App\Models\Purchase::MATERIAL_TYPES);
    })->name('lookups.material-types');

    Route::get('lookups/expense-categories', function () {
        return response()->json(\App\Models\Expense::CATEGORIES);
    })->name('lookups.expense-categories');

    Route::get('lookups/worker-types', function () {
        return response()->json(\App\Models\Worker::JOB_TYPES);
    })->name('lookups.worker-types');

    Route::get('lookups/purchase-statuses', function () {
        return response()->json(\App\Models\Purchase::STATUSES);
    })->name('lookups.purchase-statuses');

    Route::get('lookups/orders', function () {
        return response()->json(\App\Models\Order::with('client')->get(['id', 'order_number', 'client_id']));
    })->name('lookups.orders');

    Route::get('lookups/workers', function () {
        return response()->json(\App\Models\Worker::get(['id', 'name']));
    })->name('lookups.workers');

    // Profile routes
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});

// Health check endpoint
Route::get('health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
})->name('health');
