<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Order $order = null)
    {
        if ($order) {
            // Show payments for specific order
            $payments = Payment::with(['order.client', 'receivedBy'])
                ->where('order_id', $order->id)
                ->latest()
                ->paginate(15);
            
            return view('payments.index', compact('payments', 'order'));
        } else {
            // Show all payments
            $payments = Payment::with(['order.client', 'receivedBy'])
                ->latest()
                ->paginate(15);

            return view('payments.index', compact('payments'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $order_id = $request->get('order_id');
        $order = null;
        
        if ($order_id) {
            $order = Order::with('client')->findOrFail($order_id);
        }

        return view('payments.create', compact('order'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_type' => 'required|in:deposit,partial,full',
            'payment_method' => 'nullable|string',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Create the payment
            $payment = Payment::create([
                'order_id' => $request->order_id,
                'amount' => $request->amount,
                'payment_type' => $request->payment_type,
                'payment_method' => $request->payment_method,
                'payment_date' => $request->payment_date,
                'notes' => $request->notes,
                'received_by' => Auth::id(),
            ]);

            // Update order paid amount
            $order = Order::findOrFail($request->order_id);
            $order->paid_amount += $request->amount;
            $order->remaining_amount = $order->total_amount - $order->paid_amount;
            
            // Update order status if fully paid
            if ($order->remaining_amount <= 0) {
                $order->status = 'delivered';
            }
            
            $order->save();

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'تم تسجيل الدفعة بنجاح');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'حدث خطأ أثناء تسجيل الدفعة: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $payment = Payment::with(['order.client', 'receivedBy'])->findOrFail($id);
        return view('payments.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $payment = Payment::with('order')->findOrFail($id);
        return view('payments.edit', compact('payment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_type' => 'required|in:deposit,partial,full',
            'payment_method' => 'nullable|string',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $payment = Payment::findOrFail($id);
            $order = $payment->order;
            
            // Adjust order paid amount
            $order->paid_amount -= $payment->amount; // Remove old amount
            $order->paid_amount += $request->amount; // Add new amount
            $order->remaining_amount = $order->total_amount - $order->paid_amount;
            $order->save();

            // Update payment
            $payment->update([
                'amount' => $request->amount,
                'payment_type' => $request->payment_type,
                'payment_method' => $request->payment_method,
                'payment_date' => $request->payment_date,
                'notes' => $request->notes,
            ]);

            DB::commit();

            return redirect()->route('payments.show', $payment->id)
                ->with('success', 'تم تحديث الدفعة بنجاح');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'حدث خطأ أثناء تحديث الدفعة: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $payment = Payment::findOrFail($id);
            $order = $payment->order;
            
            // Adjust order paid amount
            $order->paid_amount -= $payment->amount;
            $order->remaining_amount = $order->total_amount - $order->paid_amount;
            $order->save();

            $payment->delete();

            DB::commit();

            return redirect()->route('payments.index')
                ->with('success', 'تم حذف الدفعة بنجاح');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'حدث خطأ أثناء حذف الدفعة: ' . $e->getMessage()]);
        }
    }
}
