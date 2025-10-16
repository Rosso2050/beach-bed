<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Http\Resources\PurchaseResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with('order');

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('supplier_name', 'like', "%{$search}%")
                    ->orWhere('material_type', 'like', "%{$search}%");
            });
        }

        if ($request->has('material_type')) {
            $query->where('material_type', $request->get('material_type'));
        }

        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->has('supplier_name')) {
            $query->where('supplier_name', 'like', '%' . $request->get('supplier_name') . '%');
        }

        if ($request->has('date_from')) {
            $query->whereDate('purchase_date', '>=', $request->get('date_from'));
        }

        if ($request->has('date_to')) {
            $query->whereDate('purchase_date', '<=', $request->get('date_to'));
        }

        $purchases = $query->orderBy('purchase_date', 'desc')
            ->paginate($request->get('per_page', 15));

        return view('purchases.index', compact('purchases'));
    }

    /**
     * Show the form for creating a new purchase.
     */
    public function create()
    {
        return view('purchases.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'material_type' => 'required|in:wood,iron,paint,fabric,accessories,other',
            'quantity' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'status' => 'required|in:available,used,shortage',
            'notes' => 'nullable|string',
            'order_id' => 'nullable|exists:orders,id',
        ]);

        $purchase = Purchase::create($validated);

        return redirect()->route('purchases.index')->with('success', 'تم إضافة المشتريات بنجاح');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['order', 'orders']);

        return view('purchases.show', compact('purchase'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'material_type' => 'required|in:wood,iron,paint,fabric,accessories,other',
            'quantity' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
            'purchase_date' => 'required|date',
            'status' => 'required|in:available,used,shortage',
            'notes' => 'nullable|string',
            'order_id' => 'nullable|exists:orders,id',
        ]);

        $purchase->update($validated);

        return redirect()->route('purchases.show', $purchase)->with('success', 'تم تحديث المشتريات بنجاح');
    }

    public function destroy(Purchase $purchase)
    {
        if ($purchase->orders()->count() > 0) {
            return redirect()->route('purchases.index')->with('error', 'لا يمكن حذف المشتريات لارتباطها بطلبات');
        }

        $purchase->delete();

        return redirect()->route('purchases.index')->with('success', 'تم حذف المشتريات بنجاح');
    }

    public function updateStatus(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'status' => 'required|in:available,used,shortage',
        ]);

        $purchase->update(['status' => $validated['status']]);

        return redirect()->route('purchases.show', $purchase)->with('success', 'تم تحديث حالة المخزون بنجاح');
    }

    public function getInventoryReport()
    {
        $inventory = Purchase::selectRaw('
            material_type,
            status,
            SUM(quantity) as total_quantity,
            SUM(total_cost) as total_cost,
            AVG(unit_cost) as avg_unit_cost
        ')
            ->groupBy('material_type', 'status')
            ->get()
            ->groupBy('material_type');

        return view('purchases.inventory-report', compact('inventory'));
    }
}
