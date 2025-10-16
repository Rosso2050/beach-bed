<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public routes (for authentication)
Route::post('/login', function (Request $request) {
    // Login logic here
    return response()->json(['message' => 'Login endpoint']);
});

Route::post('/register', function (Request $request) {
    // Registration logic here
    return response()->json(['message' => 'Register endpoint']);
});

// Protected routes
Route::middleware(['auth:admin'])->group(function () {

    // Clients Management
    Route::apiResource('clients', ClientController::class);
    Route::get('clients/{client}/orders', [ClientController::class, 'getClientOrders']);

    // Orders Management
    Route::apiResource('orders', OrderController::class);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus']);
    Route::post('orders/{order}/payment', [OrderController::class, 'addPayment']);

    // Purchases Management
    Route::apiResource('purchases', PurchaseController::class);
    Route::patch('purchases/{purchase}/status', [PurchaseController::class, 'updateStatus']);
    Route::get('inventory/report', [PurchaseController::class, 'getInventoryReport']);

    // Expenses Management
    Route::apiResource('expenses', ExpenseController::class);
    Route::get('expenses/category/summary', [ExpenseController::class, 'getExpensesByCategory']);
    Route::get('expenses/monthly/{year?}', [ExpenseController::class, 'getMonthlyExpenses']);

    // Workers Management
    Route::apiResource('workers', WorkerController::class);
    Route::get('workers/{worker}/attendance', [WorkerController::class, 'getWorkerAttendance']);
    Route::get('workers/wages/calculate', [WorkerController::class, 'calculateMonthlyWages']);

    // Users Management (Admin only)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('users', [UserController::class, 'apiIndex']);
        Route::get('users/{user}', [UserController::class, 'apiShow']);
        Route::post('users', [UserController::class, 'apiStore']);
        Route::put('users/{user}', [UserController::class, 'apiUpdate']);
        Route::delete('users/{user}', [UserController::class, 'apiDestroy']);
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus']);
    });

    // Reports (Admin and Accountant only)
    Route::middleware(['role:admin,accountant'])->group(function () {
        Route::get('reports/clients', [ReportController::class, 'clientsReport']);
        Route::get('reports/orders', [ReportController::class, 'ordersReport']);
        Route::get('reports/purchases', [ReportController::class, 'purchasesReport']);
        Route::get('reports/expenses', [ReportController::class, 'expensesReport']);
        Route::get('reports/profit-loss', [ReportController::class, 'profitLossReport']);
        Route::get('dashboard/summary', [ReportController::class, 'dashboardSummary']);
    });

    // Role-specific routes
    Route::middleware(['role:admin'])->group(function () {
        // Admin-only routes (user management, system settings, etc.)
        Route::get('admin/users', function () {
            return response()->json(['message' => 'Users management endpoint']);
        });
    });

    Route::middleware(['role:admin,sales_rep'])->group(function () {
        // Sales representatives can manage their own orders and clients
        Route::get('my-orders', function (Request $request) {
            return response()->json([
                'orders' => $request->user()->orders()->with(['client', 'orderItems'])->get()
            ]);
        });
    });

    // Lookup data endpoints (accessible to all authenticated users)
    Route::get('lookups/client-types', function () {
        return response()->json(\App\Models\Client::CLIENT_TYPES);
    });

    Route::get('lookups/order-statuses', function () {
        return response()->json(\App\Models\Order::STATUSES);
    });

    Route::get('lookups/material-types', function () {
        return response()->json(\App\Models\Purchase::MATERIAL_TYPES);
    });

    Route::get('lookups/expense-categories', function () {
        return response()->json(\App\Models\Expense::CATEGORIES);
    });

    Route::get('lookups/job-types', function () {
        return response()->json(\App\Models\Worker::JOB_TYPES);
    });

    Route::get('lookups/user-roles', function () {
        return response()->json(\App\Models\User::ROLES);
    });
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'timestamp' => now(),
        'version' => '1.0.0'
    ]);
});
