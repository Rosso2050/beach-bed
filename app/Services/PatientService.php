<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\PatientOrder;
use App\Models\PatientBalance;
use App\Models\Service;
use App\Models\Package;
use App\Models\ReferralDoctor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PatientService
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    /**
     * Create a new patient
     */
    public function createPatient(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Check for duplicate mobile or national ID
            $this->validateUniquePatient($data);

            $patient = Patient::create([
                'name' => $data['name'],
                'mobile_1' => $data['mobile_1'],
                'mobile_2' => $data['mobile_2'] ?? null,
                'national_id' => $data['national_id'] ?? null,
                'birth_date' => $data['birth_date'] ?? null,
                'gender' => $data['gender'] ?? null,
                'address' => $data['address'] ?? null,
                'chronic_diseases' => json_encode($data['chronic_diseases'] ?? []),
                'allergies' => json_encode($data['allergies'] ?? []),
                'surgeries' => json_encode($data['surgeries'] ?? []),
                'notes' => $data['notes'] ?? null,
                'referral_source' => $data['referral_source'] ?? null,
                'referral_doctor_id' => $data['referral_doctor_id'] ?? null,
                'referral_patient_id' => $data['referral_patient_id'] ?? null,
                'created_by' => Auth::id(),
            ]);

            return $patient;
        });
    }

    /**
     * Validate unique patient constraints
     */
    private function validateUniquePatient(array $data, $excludeId = null)
    {
        $query = Patient::query();
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        // Check mobile_1
        if (isset($data['mobile_1']) && $query->where('mobile_1', $data['mobile_1'])->exists()) {
            throw new \Exception('A patient with this mobile number already exists.');
        }

        // Check national_id if provided
        if (isset($data['national_id']) && $data['national_id']) {
            if ($query->where('national_id', $data['national_id'])->exists()) {
                throw new \Exception('A patient with this national ID already exists.');
            }
        }
    }

    /**
     * Update patient information
     */
    public function updatePatient($patientId, array $data)
    {
        return DB::transaction(function () use ($patientId, $data) {
            $patient = Patient::findOrFail($patientId);
            
            // Validate unique constraints excluding current patient
            $this->validateUniquePatient($data, $patientId);

            $patient->update([
                'name' => $data['name'] ?? $patient->name,
                'mobile_1' => $data['mobile_1'] ?? $patient->mobile_1,
                'mobile_2' => $data['mobile_2'] ?? $patient->mobile_2,
                'national_id' => $data['national_id'] ?? $patient->national_id,
                'birth_date' => $data['birth_date'] ?? $patient->birth_date,
                'gender' => $data['gender'] ?? $patient->gender,
                'address' => $data['address'] ?? $patient->address,
                'chronic_diseases' => isset($data['chronic_diseases']) ? json_encode($data['chronic_diseases']) : $patient->chronic_diseases,
                'allergies' => isset($data['allergies']) ? json_encode($data['allergies']) : $patient->allergies,
                'surgeries' => isset($data['surgeries']) ? json_encode($data['surgeries']) : $patient->surgeries,
                'notes' => $data['notes'] ?? $patient->notes,
                'referral_source' => $data['referral_source'] ?? $patient->referral_source,
                'referral_doctor_id' => $data['referral_doctor_id'] ?? $patient->referral_doctor_id,
                'referral_patient_id' => $data['referral_patient_id'] ?? $patient->referral_patient_id,
            ]);

            return $patient;
        });
    }

    /**
     * Create a new patient order
     */
    public function createPatientOrder(array $data)
    {
        return DB::transaction(function () use ($data) {
            $patient = Patient::findOrFail($data['patient_id']);
            
            // Calculate pricing
            $pricing = $this->calculateOrderPricing($data);

            $order = PatientOrder::create([
                'patient_id' => $data['patient_id'],
                'service_id' => $data['service_id'] ?? null,
                'package_id' => $data['package_id'] ?? null,
                'price' => $pricing['price'],
                'discount' => $data['discount'] ?? 0,
                'final_price' => $pricing['final_price'],
                'notes' => $data['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            // Create patient balance record
            PatientBalance::create([
                'patient_order_id' => $order->id,
                'balance' => $pricing['final_price'],
                'service' => $this->getOrderServiceName($order),
            ]);

            // Calculate and create referral commission if applicable
            if ($patient->referral_doctor_id) {
                $this->transactionService->calculateReferralCommission($order->id);
            }

            return $order;
        });
    }

    /**
     * Calculate order pricing
     */
    private function calculateOrderPricing(array $data)
    {
        $price = 0;
        
        if (isset($data['service_id']) && $data['service_id']) {
            $service = Service::findOrFail($data['service_id']);
            $price = $service->price;
        } elseif (isset($data['package_id']) && $data['package_id']) {
            $package = Package::findOrFail($data['package_id']);
            $price = $package->price;
        }

        $discount = $data['discount'] ?? 0;
        $finalPrice = $price - $discount;

        return [
            'price' => $price,
            'final_price' => max(0, $finalPrice), // Ensure non-negative
        ];
    }

    /**
     * Get order service name for balance record
     */
    private function getOrderServiceName(PatientOrder $order)
    {
        if ($order->service_id) {
            return $order->service->title ?? 'Service';
        } elseif ($order->package_id) {
            return $order->package->title ?? 'Package';
        }
        
        return 'Unknown Service';
    }

    /**
     * Get patient's complete financial summary
     */
    public function getPatientFinancialSummary($patientId)
    {
        $patient = Patient::with(['orders', 'balances'])->findOrFail($patientId);
        
        $totalOrders = $patient->orders->sum('final_price');
        $totalBalance = $this->getPatientBalance($patientId); // Use corrected balance calculation
        $totalPaid = $totalOrders - $totalBalance;
        
        return [
            'patient' => $patient,
            'total_orders' => $totalOrders,
            'total_paid' => $totalPaid,
            'total_balance' => $totalBalance,
            'orders' => $patient->orders,
            'balances' => $patient->balances,
        ];
    }

    /**
     * Search patients by various criteria
     */
    public function searchPatients(array $criteria)
    {
        $query = Patient::query();

        if (isset($criteria['name']) && $criteria['name']) {
            $query->where('name', 'like', '%' . $criteria['name'] . '%');
        }

        if (isset($criteria['mobile']) && $criteria['mobile']) {
            $query->where(function ($q) use ($criteria) {
                $q->where('mobile_1', 'like', '%' . $criteria['mobile'] . '%')
                  ->orWhere('mobile_2', 'like', '%' . $criteria['mobile'] . '%');
            });
        }

        if (isset($criteria['national_id']) && $criteria['national_id']) {
            $query->where('national_id', 'like', '%' . $criteria['national_id'] . '%');
        }

        if (isset($criteria['referral_doctor_id']) && $criteria['referral_doctor_id']) {
            $query->where('referral_doctor_id', $criteria['referral_doctor_id']);
        }

        if (isset($criteria['has_balance']) && $criteria['has_balance']) {
            $query->whereHas('balances', function ($q) {
                $q->where('balance', '>', 0);
            });
        }

        return $query->with(['referralDoctor', 'createdBy'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);
    }

    /**
     * Get patients with outstanding balances
     */
    public function getPatientsWithBalance()
    {
        return Patient::whereHas('balances', function ($query) {
            $query->where('balance', '>', 0);
        })
        ->with(['balances' => function ($query) {
            $query->where('balance', '>', 0);
        }])
        ->get()
        ->map(function ($patient) {
            $patient->total_balance = $this->getPatientBalance($patient->id); // Use corrected balance calculation
            return $patient;
        })
        ->filter(function ($patient) {
            return $patient->total_balance > 0; // Only include patients with actual remaining balance
        });
    }

    /**
     * Get patient balance
     */
    public function getPatientBalance($patientId)
    {
        $patient = Patient::with(['balances.patientOrder', 'sessions' => function($query) {
            $query->whereNotNull('done_by'); // Only completed sessions
        }])->find($patientId);
        
        if (!$patient) {
            return 0;
        }
        
        $totalBalance = 0;
        
        // Calculate balance for each service
        foreach ($patient->balances as $balance) {
            $serviceId = $balance->patientOrder->service_id;
            
            // Count completed sessions for this service
            $completedSessions = $patient->sessions
                ->where('service_id', $serviceId)
                ->whereNotNull('done_by')
                ->count();
            
            // Balance = original balance - completed sessions
            $remainingBalance = $balance->balance - $completedSessions;
            $totalBalance += max(0, $remainingBalance); // Don't allow negative balance
        }
        
        return $totalBalance;
    }

    /**
     * Get referral statistics for a doctor
     */
    public function getReferralDoctorStats($referralDoctorId)
    {
        $patients = Patient::where('referral_doctor_id', $referralDoctorId)->get();
        $totalPatients = $patients->count();
        
        $totalOrders = PatientOrder::whereIn('patient_id', $patients->pluck('id'))->sum('final_price');
        
        $referralDoctor = ReferralDoctor::findOrFail($referralDoctorId);
        $totalCommission = ($totalOrders * $referralDoctor->referral_percent) / 100;
        
        return [
            'total_patients' => $totalPatients,
            'total_orders_value' => $totalOrders,
            'total_commission' => $totalCommission,
            'referral_percent' => $referralDoctor->referral_percent,
        ];
    }
}