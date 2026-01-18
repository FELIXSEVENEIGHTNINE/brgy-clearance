<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * StoreResidentRequest
 *
 * Validates resident creation/update requests from administrators.
 */
class StoreResidentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->is_admin ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $emailRule = [
            'required',
            'string',
            'email:rfc,dns',
            'max:255',
        ];

        // If updating, allow the same email
        if ($this->method() === 'PUT' || $this->method() === 'PATCH') {
            $residentId = $this->route('resident')?->id;
            $emailRule[] = Rule::unique('residents')->ignore($residentId);
        } else {
            $emailRule[] = Rule::unique('residents');
        }

        return [
            'full_name' => ['required', 'string', 'max:255', 'min:3'],
            'address' => ['required', 'string', 'max:500'],
            'birthdate' => ['required', 'date', 'before:today'],
            'civil_status' => ['nullable', 'string', 'in:single,married,widowed,divorced'],
            'email' => $emailRule,
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Full name is required.',
            'full_name.min' => 'Full name must be at least 3 characters.',
            'address.required' => 'Address is required.',
            'birthdate.required' => 'Birthdate is required.',
            'birthdate.before' => 'Birthdate must be in the past.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Email must be a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'civil_status.in' => 'Civil status must be one of: single, married, widowed, divorced.',
        ];
    }
}
