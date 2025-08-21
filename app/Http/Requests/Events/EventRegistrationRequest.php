<?php

namespace App\Http\Requests\Events;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRegistrationRequest extends FormRequest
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
            'category_id' => [
                'required',
                'integer',
                'exists:event__categories,id',
            ],
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'medical_conditions' => 'nullable|string|max:500',
            'dietary_restrictions' => 'nullable|string|max:255',
            'shirt_size' => 'nullable|string|in:XS,S,M,L,XL,XXL',
            'accept_terms' => 'required|accepted',
            'accept_waiver' => 'required|accepted',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Debes seleccionar una categoría para participar.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',
            'category_id.unique' => 'Ya estás registrado en este evento con esta categoría.',
            'accept_terms.required' => 'Debes aceptar los términos y condiciones.',
            'accept_waiver.required' => 'Debes aceptar la renuncia de responsabilidad.',
        ];
    }
}
