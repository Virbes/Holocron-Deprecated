<?php

namespace App\Domains\Events\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class EventRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                'exists:events__categories,id',
            ],
            'emergency_contact'    => 'nullable|string|max:255',
            'emergency_phone'      => 'nullable|string|max:20',
            'medical_conditions'   => 'nullable|string|max:500',
            'dietary_restrictions' => 'nullable|string|max:255',
            'shirt_size'           => 'nullable|string|in:XS,S,M,L,XL,XXL',
            'accept_terms'         => 'required|accepted',
            'accept_waiver'        => 'required|accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required'   => 'Debes seleccionar una categoría para participar.',
            'category_id.exists'     => 'La categoría seleccionada no es válida.',
            'category_id.unique'     => 'Ya estás registrado en este evento con esta categoría.',
            'accept_terms.required'  => 'Debes aceptar los términos y condiciones.',
            'accept_waiver.required' => 'Debes aceptar la renuncia de responsabilidad.',
        ];
    }
}
