<?php

namespace App\Http\Requests;

use App\Models\CertificateLog;
use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreCertificateRequest
 *
 * Validates certificate generation requests from residents.
 */
class StoreCertificateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'resident_id' => ['required', 'integer', 'exists:residents,id'],
            'purpose' => ['required', 'string', 'max:255', 'min:5'],
            'certificate_type' => [
                'nullable',
                'string',
                'in:' . implode(',', array_keys(CertificateLog::getTypes())),
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'resident_id.required' => 'Please select a resident.',
            'resident_id.exists' => 'The selected resident does not exist.',
            'purpose.required' => 'Please provide a purpose for the certificate.',
            'purpose.min' => 'Purpose must be at least 5 characters.',
            'certificate_type.in' => 'Invalid certificate type selected.',
        ];
    }

    /**
     * Get the certificate type, defaulting to barangay clearance.
     */
    public function getCertificateType(): string
    {
        return $this->input('certificate_type', CertificateLog::TYPE_BARANGAY_CLEARANCE);
    }
}
