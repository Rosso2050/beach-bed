<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WorkerResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'job_type' => $this->job_type,
            'job_type_name' => $this->job_type_name,
            'daily_wage' => $this->daily_wage,
            'working_days' => $this->working_days,
            'monthly_wage' => $this->monthly_wage,
            'hire_date' => $this->hire_date,
            'is_active' => $this->is_active,
            'notes' => $this->notes,
            'total_wages' => $this->when($this->relationLoaded('expenses'), function() {
                return $this->expenses->where('category', 'wages')->sum('amount');
            }),
            'expenses' => ExpenseResource::collection($this->whenLoaded('expenses')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
