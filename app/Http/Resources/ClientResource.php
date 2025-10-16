<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'address' => $this->address,
            'client_type' => $this->client_type,
            'client_type_name' => $this->client_type_name,
            'email' => $this->email,
            'notes' => $this->notes,
            'is_active' => $this->is_active,
            'total_contracts' => $this->when($this->relationLoaded('orders'), function() {
                return $this->orders->sum('total_amount');
            }),
            'paid_amount' => $this->when($this->relationLoaded('orders'), function() {
                return $this->orders->sum('paid_amount');
            }),
            'outstanding_amount' => $this->when($this->relationLoaded('orders'), function() {
                return $this->orders->sum('total_amount') - $this->orders->sum('paid_amount');
            }),
            'orders_count' => $this->when($this->relationLoaded('orders'), function() {
                return $this->orders->count();
            }),
            'orders' => OrderResource::collection($this->whenLoaded('orders')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
