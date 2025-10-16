<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'address',
        'client_type',
        'email',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    const CLIENT_TYPES = [
        'individual' => 'فرد',
        'company' => 'شركة',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getClientTypeNameAttribute()
    {
        return self::CLIENT_TYPES[$this->client_type] ?? $this->client_type;
    }

    public function getTotalContractsAttribute()
    {
        return $this->orders()->sum('total_amount');
    }

    public function getPaidAmountAttribute()
    {
        return $this->orders()->sum('paid_amount');
    }

    public function getOutstandingAmountAttribute()
    {
        return $this->total_contracts - $this->paid_amount;
    }
}
