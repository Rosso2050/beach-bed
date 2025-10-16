<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExpenseResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'category' => $this->category,
            'category_name' => $this->category_name,
            'description' => $this->description,
            'amount' => $this->amount,
            'expense_date' => $this->expense_date,
            'order_id' => $this->order_id,
            'order' => $this->whenLoaded('order', function() {
                return [
                    'id' => $this->order->id,
                    'order_number' => $this->order->order_number,
                    'client_name' => $this->order->client->name ?? null,
                ];
            }),
            'worker_id' => $this->worker_id,
            'worker' => $this->whenLoaded('worker', function() {
                return [
                    'id' => $this->worker->id,
                    'name' => $this->worker->name,
                    'job_type' => $this->worker->job_type,
                ];
            }),
            'receipt_number' => $this->receipt_number,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
