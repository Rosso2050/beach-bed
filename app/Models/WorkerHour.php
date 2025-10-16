<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class WorkerHour extends Model
{
    use HasFactory;

    protected $fillable = [
        'worker_id',
        'work_date',
        'start_time',
        'end_time',
        'hours_worked',
        'hourly_rate',
        'total_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'work_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'hours_worked' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    const STATUSES = [
        'present' => 'حاضر',
        'absent' => 'غائب',
        'partial' => 'حضور جزئي',
    ];

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function getStatusNameAttribute()
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function calculateHours()
    {
        if ($this->start_time && $this->end_time) {
            $start = Carbon::parse($this->start_time);
            $end = Carbon::parse($this->end_time);
            
            // Handle overnight shifts
            if ($end->lt($start)) {
                $end->addDay();
            }
            
            $this->hours_worked = $end->diffInHours($start, true);
        }
        
        return $this->hours_worked;
    }

    public function calculateAmount()
    {
        $hourlyRate = $this->hourly_rate ?? ($this->worker->daily_wage / 8); // Assume 8-hour workday
        $this->total_amount = $this->hours_worked * $hourlyRate;
        
        return $this->total_amount;
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($workerHour) {
            if ($workerHour->start_time && $workerHour->end_time) {
                $workerHour->calculateHours();
            }
            
            if ($workerHour->hours_worked > 0) {
                $workerHour->calculateAmount();
            }
        });
    }
}