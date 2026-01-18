<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreAppointmentRequest
 *
 * Validates appointment scheduling requests from residents.
 */
class StoreAppointmentRequest extends FormRequest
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
            'appointment_date' => ['required', 'date', 'after:today'],
            'purpose' => ['required', 'string', 'max:255', 'min:5'],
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
            'appointment_date.required' => 'Please specify an appointment date.',
            'appointment_date.after' => 'Appointment date must be in the future.',
            'purpose.required' => 'Please provide the purpose of the appointment.',
            'purpose.min' => 'Purpose must be at least 5 characters.',
        ];
    }
}
