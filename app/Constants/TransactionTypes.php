<?php

namespace App\Constants;

class TransactionTypes
{
    const ORDER = 1;
    const EXPENSES = 2;
    const USER_REFERRAL = 3;
    const SALARIES = 4;
    const SESSION_PERCENT = 5;
    const DOCTOR_REFERRAL = 6;
    const EMPLOYEE_WITHDRAWALS = 7;
    const CASHBOX_DELIVER = 8;

    public static function getTypes()
    {
        return [
            self::ORDER => 'order',
            self::EXPENSES => 'expenses',
            self::USER_REFERRAL => 'user referral',
            self::SALARIES => 'salaries',
            self::SESSION_PERCENT => 'session percent',
            self::DOCTOR_REFERRAL => 'doctor referral',
            self::EMPLOYEE_WITHDRAWALS => 'Employee Withdrawals',
            self::CASHBOX_DELIVER => 'cashbox deliver',
        ];
    }

    public static function getTypeName($type)
    {
        $types = self::getTypes();
        return $types[$type] ?? 'Unknown';
    }
}