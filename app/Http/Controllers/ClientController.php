<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Http\Resources\ClientResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::with('orders');

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('client_type')) {
            $query->where('client_type', $request->get('client_type'));
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $clients = $query->paginate($request->get('per_page', 15));

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'client_type' => 'required|in:individual,company',
            'email' => 'nullable|email|unique:clients,email',
            'notes' => 'nullable|string',
        ]);

        $client = Client::create($validated);

        return redirect()->route('clients.index')->with('success', 'تم إضافة العميل بنجاح');
    }

    public function show(Client $client)
    {
        $client->load(['orders.orderItems', 'orders.salesRep']);

        return view('clients.show', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'client_type' => 'required|in:individual,company',
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $client->update($validated);

        return redirect()->route('clients.show', $client)->with('success', 'تم تحديث بيانات العميل بنجاح');
    }

    public function destroy(Client $client)
    {
        if ($client->orders()->count() > 0) {
            return redirect()->route('clients.index')->with('error', 'لا يمكن حذف العميل لوجود طلبات مرتبطة به');
        }

        $client->delete();

        return redirect()->route('clients.index')->with('success', 'تم حذف العميل بنجاح');
    }

    public function getClientOrders(Client $client)
    {
        $orders = $client->orders()
            ->with(['orderItems', 'salesRep'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('clients.orders', compact('client', 'orders'));
    }
}
