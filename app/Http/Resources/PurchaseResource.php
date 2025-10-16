<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'supplier_name' => $this->supplier_name,
            'material_type' => $this->material_type,
            'material_type_name' => $this->material_type_name,
            'quantity' => $this->quantity,
            'unit_cost' => $this->unit_cost,
            'total_cost' => $this->total_cost,
            'purchase_date' => $this->purchase_date,
            'status' => $this->status,
            'status_name' => $this->status_name,
            'notes' => $this->notes,
            'order_id' => $this->order_id,
            'order' => new OrderResource($this->whenLoaded('order')),
            'orders' => OrderResource::collection($this->whenLoaded('orders')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
