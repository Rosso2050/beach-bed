<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Worker extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'job_type',
        'daily_wage',
        'working_days',
        'hire_date',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'daily_wage' => 'decimal:2',
        'working_days' => 'integer',
        'is_active' => 'boolean',
    ];

    const JOB_TYPES = [
        'carpenter' => 'نجار',
        'blacksmith' => 'حداد',
        'upholsterer' => 'منجد',
        'tailor' => 'خياط',
        'painter' => 'دهان',
        'helper' => 'مساعد',
    ];

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function getJobTypeNameAttribute()
    {
        return self::JOB_TYPES[$this->job_type] ?? $this->job_type;
    }

    public function getMonthlyWageAttribute()
    {
        return $this->daily_wage * $this->working_days;
    }

    public function getTotalWagesAttribute()
    {
        return $this->expenses()->where('category', 'wages')->sum('amount');
    }

    public function workerHours()
    {
        return $this->hasMany(WorkerHour::class);
    }

    public function getHourlyRateAttribute()
    {
        return $this->daily_wage / 8; // Assume 8-hour workday
    }

    public function getMonthlyTrackedHours($month = null, $year = null)
    {
        $month = $month ?? now()->month;
        $year = $year ?? now()->year;

        return $this->workerHours()
            ->whereMonth('work_date', $month)
            ->whereYear('work_date', $year)
            ->sum('hours_worked');
    }

    public function getMonthlyTrackedAmount($month = null, $year = null)
    {
        $month = $month ?? now()->month;
        $year = $year ?? now()->year;

        return $this->workerHours()
            ->whereMonth('work_date', $month)
            ->whereYear('work_date', $year)
            ->sum('total_amount');
    }

    public function getReservedFunds($month = null, $year = null)
    {
        $trackedAmount = $this->getMonthlyTrackedAmount($month, $year);
        $paidAmount = $this->expenses()
            ->where('category', 'wages')
            ->whereMonth('expense_date', $month ?? now()->month)
            ->whereYear('expense_date', $year ?? now()->year)
            ->sum('amount');

        return $trackedAmount - $paidAmount;
    }
}
