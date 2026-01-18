<?php

namespace App;

/**
 * AppConstants
 *
 * Central location for application-wide constants.
 */
class AppConstants
{
    // Certificate Types
    const CERTIFICATE_BARANGAY_CLEARANCE = 'barangay_clearance';
    const CERTIFICATE_RESIDENCY = 'residency';
    const CERTIFICATE_INDIGENCY = 'indigency';

    const CERTIFICATE_TYPES = [
        self::CERTIFICATE_BARANGAY_CLEARANCE => 'Barangay Clearance',
        self::CERTIFICATE_RESIDENCY => 'Residency Certificate',
        self::CERTIFICATE_INDIGENCY => 'Indigency Certificate',
    ];

    // Appointment Statuses
    const APPOINTMENT_PENDING = 'pending';
    const APPOINTMENT_CONFIRMED = 'confirmed';
    const APPOINTMENT_CANCELLED = 'cancelled';
    const APPOINTMENT_COMPLETED = 'completed';

    const APPOINTMENT_STATUSES = [
        self::APPOINTMENT_PENDING => 'Pending',
        self::APPOINTMENT_CONFIRMED => 'Confirmed',
        self::APPOINTMENT_CANCELLED => 'Cancelled',
        self::APPOINTMENT_COMPLETED => 'Completed',
    ];

    // Civil Statuses
    const CIVIL_STATUS_SINGLE = 'single';
    const CIVIL_STATUS_MARRIED = 'married';
    const CIVIL_STATUS_WIDOWED = 'widowed';
    const CIVIL_STATUS_DIVORCED = 'divorced';

    const CIVIL_STATUSES = [
        self::CIVIL_STATUS_SINGLE => 'Single',
        self::CIVIL_STATUS_MARRIED => 'Married',
        self::CIVIL_STATUS_WIDOWED => 'Widowed',
        self::CIVIL_STATUS_DIVORCED => 'Divorced',
    ];

    // Pagination
    const PAGINATE_PER_PAGE = 15;

    // Storage Paths
    const STORAGE_CERTIFICATES_PATH = 'certificates';
}
