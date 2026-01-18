<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * PublicCertificateRequest
 *
 * Validates public certificate requests from non-authenticated residents.
 * Used when residents request certificates without logging in.
 */
class PublicCertificateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Public requests don't require authentication
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255', 'min:3'],
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'purpose' => ['required', 'string', 'max:255', 'min:5'],
            'certificate_type' => [
                'nullable',
                'string',
                'in:barangay_clearance,residency,indigency',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Please provide your full name.',
            'full_name.min' => 'Full name must be at least 3 characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'purpose.required' => 'Please specify the purpose for the certificate.',
            'purpose.min' => 'Purpose must be at least 5 characters.',
            'certificate_type.in' => 'Invalid certificate type selected.',
        ];
    }

    /**
     * Get the certificate type, defaulting to barangay clearance.
     */
    public function getCertificateType(): string
    {
        return $this->input('certificate_type', 'barangay_clearance');
    }
}
