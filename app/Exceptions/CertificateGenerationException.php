<?php

namespace App\Exceptions;

use Exception;

/**
 * CertificateGenerationException
 *
 * Exception thrown when certificate generation fails.
 */
class CertificateGenerationException extends Exception
{
    public function __construct(string $message = 'Failed to generate certificate', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function report(): void
    {
        \Illuminate\Support\Facades\Log::error('Certificate Generation Error: ' . $this->message);
    }

    public function render(): string
    {
        return 'An error occurred while generating the certificate. Please try again.';
    }
}
