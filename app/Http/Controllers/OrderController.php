<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Http\Resources\OrderResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['client', 'salesRep', 'orderItems']);
        $date_from=$request->get('date_from')??Carbon::now()->firstOfMonth()->format('Y-m-d');
        $date_to=$request->get('date_from')??Carbon::now()->format('Y-m-d');
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('client', function($clientQuery) use ($search) {
                        $clientQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->has('client_id')) {
            $query->where('client_id', $request->get('client_id'));
        }

        if ($request->has('sales_rep_id')) {
            $query->where('sales_rep_id', $request->get('sales_rep_id'));
        }

        if ($date_from) {
            $query->whereDate('created_at', '>=', $date_from);
        }

        if ($date_to) {
            $query->whereDate('created_at', '<=', $date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        $clients = \App\Models\Client::where('is_active', true)->orderBy('name')->get();
        $sales_reps = \App\Models\User::whereIn('role', ['admin', 'sales_rep'])->orderBy('name')->get();

        return view('orders.index', compact('orders', 'clients', 'sales_reps'));
    }

    public function create()
    {
        $clients = \App\Models\Client::where('is_active', true)->orderBy('name')->get();
        $sales_reps = \App\Models\User::whereIn('role', ['admin', 'sales_rep'])->orderBy('name')->get();

        return view('orders.create', compact('clients', 'sales_reps'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'sales_rep_id' => 'required|exists:users,id',
            'delivery_date' => 'nullable|date|after:today',
            'notes' => 'nullable|string',
            'deposit_amount' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.size' => 'nullable|string|max:100',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'client_id' => $validated['client_id'],
                'sales_rep_id' => $validated['sales_rep_id'],
                'delivery_date' => $validated['delivery_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'deposit_amount' => $validated['deposit_amount'] ?? 0,
                'paid_amount' => $validated['deposit_amount'] ?? 0,
            ]);

            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_name' => $item['product_name'],
                    'size' => $item['size'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'notes' => $item['notes'] ?? null,
                ]);
                $totalAmount += $orderItem->total_price;
            }

            $order->update([
                'total_amount' => $totalAmount,
                'remaining_amount' => $totalAmount - ($validated['deposit_amount'] ?? 0),
            ]);

            DB::commit();

            return redirect()->route('orders.show', $order)->with('success', 'تم إنشاء الطلب بنجاح');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'حدث خطأ أثناء إنشاء الطلب')->withInput();
        }
    }

    public function show(Order $order)
    {
        $order->load(['client', 'salesRep', 'orderItems', 'expenses', 'purchases']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $clients = \App\Models\Client::where('is_active', true)->orderBy('name')->get();
        $sales_reps = \App\Models\User::whereIn('role', ['admin', 'sales_rep'])->orderBy('name')->get();

        return view('orders.edit', compact('order', 'clients', 'sales_reps'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'sales_rep_id' => 'required|exists:users,id',
            'status' => 'required|in:in_production,ready_for_delivery,delivered,cancelled',
            'delivery_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'paid_amount' => 'nullable|numeric|min:0',
        ]);

        $order->update($validated);

        if (isset($validated['paid_amount'])) {
            $order->update([
                'remaining_amount' => $order->total_amount - $validated['paid_amount']
            ]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'تم تحديث الطلب بنجاح');
    }

    public function destroy(Order $order)
    {
        if ($order->status === 'delivered') {
            return redirect()->route('orders.index')->with('error', 'لا يمكن حذف طلب تم تسليمه');
        }

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'تم حذف الطلب بنجاح');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:in_production,ready_for_delivery,delivered,cancelled',
        ]);

        $order->update(['status' => $validated['status']]);

        // Check if this is an API request
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث حالة الطلب بنجاح',
                'order' => $order->fresh()
            ]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'تم تحديث حالة الطلب بنجاح');
    }

    public function addPayment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $newPaidAmount = $order->paid_amount + $validated['amount'];

        if ($newPaidAmount > $order->total_amount) {
            return redirect()->route('orders.show', $order)->with('error', 'المبلغ المدفوع يتجاوز إجمالي الطلب');
        }

        $order->update([
            'paid_amount' => $newPaidAmount,
            'remaining_amount' => $order->total_amount - $newPaidAmount,
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'تم إضافة الدفعة بنجاح');
    }

    public function duplicate(Order $order)
    {
        $clients = \App\Models\Client::where('is_active', true)->orderBy('name')->get();
        $sales_reps = \App\Models\User::whereIn('role', ['admin', 'sales_rep'])->orderBy('name')->get();

        // Load order items for duplication
        $order->load('orderItems');

        return view('orders.create', compact('clients', 'sales_reps', 'order'));
    }
}
