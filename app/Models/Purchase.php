<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_name',
        'material_type',
        'quantity',
        'unit_cost',
        'total_cost',
        'purchase_date',
        'status',
        'notes',
        'order_id',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    const MATERIAL_TYPES = [
        'wood' => 'خشب',
        'iron' => 'حديد',
        'paint' => 'دهان',
        'fabric' => 'قماش',
        'accessories' => 'إكسسوارات',
        'other' => 'أخرى',
    ];

    const STATUSES = [
        'available' => 'متوفر',
        'used' => 'مستخدم',
        'shortage' => 'نقص',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_purchases');
    }

    public function getMaterialTypeNameAttribute()
    {
        return self::MATERIAL_TYPES[$this->material_type] ?? $this->material_type;
    }

    public function getStatusNameAttribute()
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($purchase) {
            $purchase->total_cost = $purchase->quantity * $purchase->unit_cost;
        });
    }
}
