<?php

namespace App\Http\Requests;

use App\Enums\EventModality;
use Illuminate\Foundation\Http\FormRequest;

class StoreEventGeneralInfoRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'event_type_id' => ['required', 'exists:event__types,id'],
            'location' => ['required', 'string', 'max:255'],
            'place' => ['nullable', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'modality' => ['required', 'in:' . implode(',', EventModality::all())],
            'start_date' => ['required', 'date', 'after:today'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'start_time' => ['required', 'date_format:H:i'],
            'price' => ['required', 'numeric', 'min:0'],
            'race_type' => ['required', 'string', 'max:255'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del evento es obligatorio.',
            'event_type_id.required' => 'El tipo de evento es obligatorio.',
            'event_type_id.exists' => 'El tipo de evento seleccionado no es válido.',
            'location.required' => 'La ubicación es obligatoria.',
            'country.required' => 'El país es obligatorio.',
            'state.required' => 'El estado es obligatorio.',
            'modality.required' => 'La modalidad es obligatoria.',
            'modality.in' => 'La modalidad debe ser Física o Virtual.',
            'start_date.required' => 'La fecha de inicio es obligatoria.',
            'start_date.after' => 'La fecha de inicio debe ser posterior a hoy.',
            'end_date.after' => 'La fecha de fin debe ser posterior a la fecha de inicio.',
            'start_time.required' => 'La hora de inicio es obligatoria.',
            'start_time.date_format' => 'La hora de inicio debe tener el formato HH:MM.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric' => 'El precio debe ser un número.',
            'price.min' => 'El precio no puede ser negativo.',
            'race_type.required' => 'El tipo de carrera es obligatorio.',
            'max_participants.integer' => 'El número máximo de participantes debe ser un número entero.',
            'max_participants.min' => 'El número máximo de participantes debe ser mayor a 0.',
        ];
    }
}