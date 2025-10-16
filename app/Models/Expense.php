<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'description',
        'amount',
        'expense_date',
        'order_id',
        'worker_id',
        'receipt_number',
        'notes',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
    ];

    const CATEGORIES = [
        'wages' => 'أجور عمال',
        'transportation' => 'نقل وتوصيل',
        'electricity' => 'كهرباء',
        'water' => 'مياه',
        'telephone' => 'هاتف',
        'materials' => 'مواد خام',
        'maintenance' => 'صيانة',
        'other' => 'أخرى',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function getCategoryNameAttribute()
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
