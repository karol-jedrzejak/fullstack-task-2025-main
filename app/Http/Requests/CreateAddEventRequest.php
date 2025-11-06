<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateAddEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ads_id' => ['required','numeric'],
            'event_type' => ['required', Rule::in(['click','impression'])],
        ];
    }

    
    /**
     * Custom Messages
     */
    public function messages(): array
    {
        return [
            'event_type.in' => 'Event Type must be "click" or "impression".',
        ];
    }
}
