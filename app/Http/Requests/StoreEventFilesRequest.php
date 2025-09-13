<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventFilesRequest extends FormRequest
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
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'convocatoria' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'event_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'shirt_design' => ['nullable', 'array'],
            'shirt_design.*' => ['file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'medal_design' => ['nullable', 'array'],
            'medal_design.*' => ['file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'promotional_design' => ['nullable', 'array'],
            'promotional_design.*' => ['file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'promotional_descriptions' => ['nullable', 'array'],
            'promotional_descriptions.*' => ['string', 'max:255'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'logo.mimes' => 'El logo debe ser una imagen (JPG, JPEG, PNG).',
            'logo.max' => 'El logo no debe superar los 2MB.',
            'convocatoria.mimes' => 'La convocatoria debe ser un archivo PDF o documento Word.',
            'convocatoria.max' => 'La convocatoria no debe superar los 5MB.',
            'event_image.mimes' => 'La imagen del evento debe ser una imagen (JPG, JPEG, PNG).',
            'event_image.max' => 'La imagen del evento no debe superar los 2MB.',
            'shirt_design.*.mimes' => 'Los diseños de playera deben ser imágenes (JPG, JPEG, PNG).',
            'shirt_design.*.max' => 'Cada diseño de playera no debe superar los 2MB.',
            'medal_design.*.mimes' => 'Los diseños de medalla deben ser imágenes (JPG, JPEG, PNG).',
            'medal_design.*.max' => 'Cada diseño de medalla no debe superar los 2MB.',
            'promotional_design.*.mimes' => 'Los diseños promocionales deben ser imágenes (JPG, JPEG, PNG).',
            'promotional_design.*.max' => 'Cada diseño promocional no debe superar los 2MB.',
        ];
    }
}