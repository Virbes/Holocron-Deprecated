<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventSponsorsRequest extends FormRequest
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
            'sponsors' => ['required', 'array', 'min:1'],
            'sponsors.*.name' => ['required', 'string', 'max:255'],
            'sponsors.*.logo' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'sponsors.*.website_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'sponsors.required' => 'Debe agregar al menos un patrocinador.',
            'sponsors.min' => 'Debe agregar al menos un patrocinador.',
            'sponsors.*.name.required' => 'El nombre del patrocinador es obligatorio.',
            'sponsors.*.name.max' => 'El nombre del patrocinador no debe superar los 255 caracteres.',
            'sponsors.*.logo.required' => 'El logo del patrocinador es obligatorio.',
            'sponsors.*.logo.mimes' => 'El logo debe ser una imagen (JPG, JPEG, PNG).',
            'sponsors.*.logo.max' => 'El logo no debe superar los 2MB.',
            'sponsors.*.website_url.url' => 'La URL del sitio web debe ser válida.',
            'sponsors.*.website_url.max' => 'La URL no debe superar los 255 caracteres.',
        ];
    }
}