<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    const ROLES = [
        'admin' => 'مدير',
        'accountant' => 'محاسب',
        'sales_rep' => 'مندوب مبيعات',
        'employee' => 'موظف',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'sales_rep_id');
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public function getRoleNameAttribute()
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function getRoleDisplayName()
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function getRoleBadgeColor()
    {
        $colors = [
            'admin' => 'danger',
            'accountant' => 'warning',
            'sales_rep' => 'success',
            'employee' => 'info',
        ];
        
        return $colors[$this->role] ?? 'secondary';
    }

    public function getRoleDescription()
    {
        switch ($this->role) {
            case 'admin':
                return 'Full system control including user management, reports, and settings';
            case 'accountant':
                return 'Access to financial reports and accounting features';
            case 'sales_rep':
                return 'Manage clients and orders within assigned territory';
            case 'worker':
                return 'View and update assigned work orders';
            default:
                return 'Basic user access';
        }
    }

    /**
     * Check if the user is an admin
     *
     * @return bool
     */
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }
}
