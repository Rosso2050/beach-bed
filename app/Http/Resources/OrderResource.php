<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'client_id' => $this->client_id,
            'client' => new ClientResource($this->whenLoaded('client')),
            'sales_rep_id' => $this->sales_rep_id,
            'sales_rep' => $this->whenLoaded('salesRep', function() {
                return [
                    'id' => $this->salesRep->id,
                    'name' => $this->salesRep->name,
                    'role' => $this->salesRep->role,
                ];
            }),
            'total_amount' => $this->total_amount,
            'paid_amount' => $this->paid_amount,
            'outstanding_amount' => $this->outstanding_amount,
            'status' => $this->status,
            'status_name' => $this->status_name,
            'delivery_date' => $this->delivery_date,
            'notes' => $this->notes,
            'deposit_amount' => $this->deposit_amount,
            'remaining_amount' => $this->remaining_amount,
            'order_items' => OrderItemResource::collection($this->whenLoaded('orderItems')),
            'expenses' => ExpenseResource::collection($this->whenLoaded('expenses')),
            'purchases' => PurchaseResource::collection($this->whenLoaded('purchases')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

class OrderItemResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'product_name' => $this->product_name,
            'size' => $this->size,
            'quantity' => $this->quantity,
            'unit_price' => $this->unit_price,
            'total_price' => $this->total_price,
            'notes' => $this->notes,
        ];
    }
}
