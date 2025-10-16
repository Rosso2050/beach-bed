<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Patient;
use App\Models\PatientBalance;
use App\Models\CashBox;
use App\Constants\TransactionTypes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionService
{
    /**
     * Create a new transaction
     */
    public function createTransaction(array $data)
    {
        return DB::transaction(function () use ($data) {
            $transaction = Transaction::create([
                'from' => $data['from'] ?? null,
                'to' => $data['to'] ?? null,
                'type' => $data['type'],
                'amount' => $data['amount'],
                'paymentway_id' => $data['paymentway_id'] ?? null,
                'affecting' => $data['affecting'] ?? null,
                'note' => $data['note'] ?? null,
                'created_by' => Auth::id(),
            ]);

            // Update balances based on transaction type
            $this->updateBalances($transaction);

            return $transaction;
        });
    }

    /**
     * Update patient and cash box balances based on transaction
     */
    private function updateBalances(Transaction $transaction)
    {
        switch ($transaction->type) {
            case TransactionTypes::PATIENT_PAYMENT:
                $this->handlePatientPayment($transaction);
                break;
            case TransactionTypes::PATIENT_REFUND:
                $this->handlePatientRefund($transaction);
                break;
            case TransactionTypes::EXPENSE:
                $this->handleExpense($transaction);
                break;
            case TransactionTypes::INCOME:
                $this->handleIncome($transaction);
                break;
        }
    }

    /**
     * Handle patient payment transaction
     */
    private function handlePatientPayment(Transaction $transaction)
    {
        if ($transaction->affecting) {
            // Update patient balance
            $balance = PatientBalance::where('patient_order_id', $transaction->affecting)->first();
            if ($balance) {
                $balance->balance -= $transaction->amount;
                $balance->save();
            }
        }

        // Add to cash box
        if ($transaction->to) {
            $this->updateCashBoxBalance($transaction->to, $transaction->amount);
        }
    }

    /**
     * Handle patient refund transaction
     */
    private function handlePatientRefund(Transaction $transaction)
    {
        if ($transaction->affecting) {
            // Update patient balance
            $balance = PatientBalance::where('patient_order_id', $transaction->affecting)->first();
            if ($balance) {
                $balance->balance += $transaction->amount;
                $balance->save();
            }
        }

        // Deduct from cash box
        if ($transaction->from) {
            $this->updateCashBoxBalance($transaction->from, -$transaction->amount);
        }
    }

    /**
     * Handle expense transaction
     */
    private function handleExpense(Transaction $transaction)
    {
        if ($transaction->from) {
            $this->updateCashBoxBalance($transaction->from, -$transaction->amount);
        }
    }

    /**
     * Handle income transaction
     */
    private function handleIncome(Transaction $transaction)
    {
        if ($transaction->to) {
            $this->updateCashBoxBalance($transaction->to, $transaction->amount);
        }
    }

    /**
     * Update cash box balance
     */
    private function updateCashBoxBalance($cashBoxId, $amount)
    {
        // This would be implemented based on your cash box balance tracking system
        // For now, we'll just log the transaction
    }

    /**
     * Get patient balance summary
     */
    public function getPatientBalanceSummary($patientId)
    {
        $patient = Patient::findOrFail($patientId);
        
        $totalOrders = $patient->orders()->sum('final_price');
        $totalPaid = Transaction::where('type', TransactionTypes::PATIENT_PAYMENT)
            ->whereHas('patientOrder', function ($query) use ($patientId) {
                $query->where('patient_id', $patientId);
            })
            ->sum('amount');
        
        $totalRefunds = Transaction::where('type', TransactionTypes::PATIENT_REFUND)
            ->whereHas('patientOrder', function ($query) use ($patientId) {
                $query->where('patient_id', $patientId);
            })
            ->sum('amount');

        return [
            'total_orders' => $totalOrders,
            'total_paid' => $totalPaid,
            'total_refunds' => $totalRefunds,
            'balance' => $totalOrders - $totalPaid + $totalRefunds,
        ];
    }

    /**
     * Calculate referral commission
     */
    public function calculateReferralCommission($patientOrderId)
    {
        $order = \App\Models\PatientOrder::with('patient.referralDoctor')->findOrFail($patientOrderId);
        
        if ($order->patient->referralDoctor && $order->patient->referralDoctor->referral_percent > 0) {
            $commission = ($order->final_price * $order->patient->referralDoctor->referral_percent) / 100;
            
            // Create commission transaction
            return $this->createTransaction([
                'type' => TransactionTypes::REFERRAL_COMMISSION,
                'amount' => $commission,
                'affecting' => $patientOrderId,
                'note' => 'Referral commission for Dr. ' . $order->patient->referralDoctor->name,
            ]);
        }

        return null;
    }
}