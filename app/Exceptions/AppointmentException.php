<?php

namespace App\Exceptions;

use Exception;

/**
 * AppointmentException
 *
 * Exception thrown when appointment operations fail.
 */
class AppointmentException extends Exception
{
    public function __construct(string $message = 'Appointment operation failed', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function report(): void
    {
        \Illuminate\Support\Facades\Log::error('Appointment Error: ' . $this->message);
    }

    public function render(): string
    {
        return $this->message;
    }
}
