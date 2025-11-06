<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAddRequest extends FormRequest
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
            'text' => ['required','string','min:10','max:1000'],
            'file' => ['required','file','mimes:jpg','max:2048'],
        ];
    }

    /**
     * Custom Messages
     */
    public function messages(): array
    {
        return [
            'file.mimes' => 'File must have ".jpg" extenion.',
            'file.max' => 'File must not larger than 2 MB.',
        ];
    }
}
