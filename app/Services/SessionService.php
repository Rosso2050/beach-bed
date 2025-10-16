<?php

namespace App\Services;

use App\Models\Session;
use App\Models\Patient;
use App\Models\User;
use App\Models\Service;
use App\Models\ServiceType;
use App\Constants\SessionStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SessionService
{
    /**
     * Book a new session
     */
    public function bookSession(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Validate availability
            $this->validateSessionAvailability($data);

            $session = Session::create([
                'patient_id' => $data['patient_id'],
                'doctor_id' => $data['doctor_id'],
                'service_id' => $data['service_id'],
                'service_type_id' => $data['service_type_id'] ?? null,
                'session_date' => $data['session_date'],
                'duration' => $data['duration'] ?? 60, // Default 60 minutes
                'status' => SessionStatus::BOOKED,
                'notes' => $data['notes'] ?? null,
                'booked_by' => Auth::id(),
            ]);

            return $session;
        });
    }

    /**
     * Validate session availability
     */
    private function validateSessionAvailability(array $data)
    {
        $sessionDate = Carbon::parse($data['session_date']);
        $duration = $data['duration'] ?? 60;
        $endTime = $sessionDate->copy()->addMinutes($duration);

        // Check doctor availability
        $conflictingSessions = Session::where('doctor_id', $data['doctor_id'])
            ->where('status', '!=', SessionStatus::CANCELLED)
            ->where(function ($query) use ($sessionDate, $endTime) {
                $query->whereBetween('session_date', [$sessionDate, $endTime])
                    ->orWhere(function ($q) use ($sessionDate, $endTime) {
                        $q->where('session_date', '<=', $sessionDate)
                            ->whereRaw('DATE_ADD(session_date, INTERVAL duration MINUTE) > ?', [$sessionDate]);
                    });
            })
            ->exists();

        if ($conflictingSessions) {
            throw new \Exception('Doctor is not available at the selected time.');
        }

        // Check if session is in the past
        if ($sessionDate->isPast()) {
            throw new \Exception('Cannot book sessions in the past.');
        }

        // Check business hours (assuming 8 AM to 8 PM)
        $hour = $sessionDate->hour;
        if ($hour < 8 || $hour >= 20) {
            throw new \Exception('Sessions can only be booked between 8 AM and 8 PM.');
        }
    }

    /**
     * Reschedule a session
     */
    public function rescheduleSession($sessionId, array $data)
    {
        return DB::transaction(function () use ($sessionId, $data) {
            $session = Session::findOrFail($sessionId);

            if ($session->status === SessionStatus::COMPLETED) {
                throw new \Exception('Cannot reschedule completed sessions.');
            }

            if ($session->status === SessionStatus::CANCELLED) {
                throw new \Exception('Cannot reschedule cancelled sessions.');
            }

            // Validate new time availability
            $this->validateSessionAvailability(array_merge([
                'doctor_id' => $session->doctor_id,
                'duration' => $session->duration,
            ], $data));

            $session->update([
                'session_date' => $data['session_date'],
                'notes' => ($session->notes ?? '') . '\n[Rescheduled] ' . ($data['reschedule_reason'] ?? 'No reason provided'),
            ]);

            return $session;
        });
    }

    /**
     * Cancel a session
     */
    public function cancelSession($sessionId, $reason = null)
    {
        return DB::transaction(function () use ($sessionId, $reason) {
            $session = Session::findOrFail($sessionId);

            if ($session->status === SessionStatus::COMPLETED) {
                throw new \Exception('Cannot cancel completed sessions.');
            }

            if ($session->status === SessionStatus::CANCELLED) {
                throw new \Exception('Session is already cancelled.');
            }

            $session->update([
                'status' => SessionStatus::CANCELLED,
                'notes' => ($session->notes ?? '') . '\n[Cancelled] ' . ($reason ?? 'No reason provided'),
            ]);

            return $session;
        });
    }

    /**
     * Mark session as completed
     */
    public function completeSession($sessionId, array $data = [])
    {
        return DB::transaction(function () use ($sessionId, $data) {
            $session = Session::findOrFail($sessionId);

            if ($session->status === SessionStatus::COMPLETED) {
                throw new \Exception('Session is already completed.');
            }

            if ($session->status === SessionStatus::CANCELLED) {
                throw new \Exception('Cannot complete cancelled sessions.');
            }

            $session->update([
                'status' => SessionStatus::COMPLETED,
                'done_by' => Auth::id(),
                'notes' => ($session->notes ?? '') . '\n[Completed] ' . ($data['completion_notes'] ?? ''),
            ]);

            return $session;
        });
    }

    /**
     * Get doctor's schedule for a specific date
     */
    public function getDoctorSchedule($doctorId, $date)
    {
        $startOfDay = Carbon::parse($date)->startOfDay();
        $endOfDay = Carbon::parse($date)->endOfDay();

        return Session::where('doctor_id', $doctorId)
            ->whereBetween('session_date', [$startOfDay, $endOfDay])
            ->where('status', '!=', SessionStatus::CANCELLED)
            ->with(['patient', 'service', 'serviceType'])
            ->orderBy('session_date')
            ->get();
    }

    /**
     * Get available time slots for a doctor on a specific date
     */
    public function getAvailableTimeSlots($doctorId, $date, $duration = 60)
    {
        $schedule = $this->getDoctorSchedule($doctorId, $date);
        $availableSlots = [];
        
        $startHour = 8; // 8 AM
        $endHour = 20;  // 8 PM
        
        $currentTime = Carbon::parse($date)->setHour($startHour)->setMinute(0)->setSecond(0);
        $endTime = Carbon::parse($date)->setHour($endHour)->setMinute(0)->setSecond(0);
        
        while ($currentTime->addMinutes($duration)->lte($endTime)) {
            $slotEnd = $currentTime->copy()->addMinutes($duration);
            
            $isAvailable = true;
            foreach ($schedule as $session) {
                $sessionStart = Carbon::parse($session->session_date);
                $sessionEnd = $sessionStart->copy()->addMinutes($session->duration);
                
                if ($currentTime->lt($sessionEnd) && $slotEnd->gt($sessionStart)) {
                    $isAvailable = false;
                    break;
                }
            }
            
            if ($isAvailable && $currentTime->isFuture()) {
                $availableSlots[] = [
                    'start_time' => $currentTime->format('H:i'),
                    'end_time' => $slotEnd->format('H:i'),
                    'datetime' => $currentTime->toDateTimeString(),
                ];
            }
            
            $currentTime->addMinutes(30); // 30-minute intervals
        }
        
        return $availableSlots;
    }

    /**
     * Get patient's session history
     */
    public function getPatientSessionHistory($patientId)
    {
        return Session::where('patient_id', $patientId)
            ->with(['doctor', 'service', 'serviceType'])
            ->orderBy('session_date', 'desc')
            ->get();
    }

    /**
     * Get session statistics for a doctor
     */
    public function getDoctorSessionStats($doctorId, $startDate = null, $endDate = null)
    {
        $query = Session::where('doctor_id', $doctorId);
        
        if ($startDate) {
            $query->where('session_date', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->where('session_date', '<=', $endDate);
        }
        
        $totalSessions = $query->count();
        $completedSessions = $query->where('status', SessionStatus::COMPLETED)->count();
        $cancelledSessions = $query->where('status', SessionStatus::CANCELLED)->count();
        $bookedSessions = $query->where('status', SessionStatus::BOOKED)->count();
        
        return [
            'total_sessions' => $totalSessions,
            'completed_sessions' => $completedSessions,
            'cancelled_sessions' => $cancelledSessions,
            'booked_sessions' => $bookedSessions,
            'completion_rate' => $totalSessions > 0 ? round(($completedSessions / $totalSessions) * 100, 2) : 0,
        ];
    }
}