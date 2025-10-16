<?php

namespace App\Constants;

class SessionStatus
{
    const BOOKED = 1;
    const CONFIRMED = 2;
    const IN_PROGRESS = 3;
    const COMPLETED = 4;
    const CANCELLED = 5;
    const NO_SHOW = 6;

    /**
     * Get all session statuses
     */
    public static function getAll()
    {
        return [
            self::BOOKED => 'محجوز',
            self::CONFIRMED => 'مؤكد',
            self::IN_PROGRESS => 'جاري',
            self::COMPLETED => 'مكتمل',
            self::CANCELLED => 'ملغي',
            self::NO_SHOW => 'لم يحضر',
        ];
    }

    /**
     * Get status name
     */
    public static function getName($status)
    {
        $statuses = self::getAll();
        return $statuses[$status] ?? 'غير معروف';
    }

    /**
     * Get status badge class for UI
     */
    public static function getBadgeClass($status)
    {
        switch ($status) {
            case self::BOOKED:
                return 'badge-warning';
            case self::CONFIRMED:
                return 'badge-info';
            case self::IN_PROGRESS:
                return 'badge-primary';
            case self::COMPLETED:
                return 'badge-success';
            case self::CANCELLED:
                return 'badge-danger';
            case self::NO_SHOW:
                return 'badge-secondary';
            default:
                return 'badge-light';
        }
    }
}