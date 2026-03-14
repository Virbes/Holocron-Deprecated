<?php

namespace App\Domains\Events\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

use App\Domains\Events\Enums\EventBranch;
use App\Domains\Events\Enums\EventCategory;

class StoreEventDistancesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'distances'               => 'required|array|min:1',
            'distances.*.name'        => 'required|string|max:255',
            'distances.*.category'    => ['required', Rule::in(EventCategory::all())],
            'distances.*.branch'      => ['required', Rule::in(EventBranch::all())],
            'distances.*.distance'    => 'required|numeric|min:0.1',
            'distances.*.description' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'distances.required'            => 'Debe agregar al menos una distancia.', 
            'distances.min'                 => 'Debe agregar al menos una distancia.',
            'distances.*.name.required'     => 'El nombre de la distancia es obligatorio.',
            'distances.*.name.max'          => 'El nombre de la distancia no debe superar los 255 caracteres.',
            'distances.*.category.required' => 'La categoría es obligatoria.',
            'distances.*.category.in'       => 'La categoría seleccionada no es válida.',
            'distances.*.branch.required'   => 'La rama es obligatoria.',
            'distances.*.branch.in'         => 'La rama seleccionada no es válida.',
            'distances.*.distance.required' => 'La distancia es obligatoria.',
            'distances.*.distance.numeric'  => 'La distancia debe ser un número.',
            'distances.*.distance.min'      => 'La distancia debe ser mayor a 0.',
            'distances.*.description.max'   => 'La descripción no debe superar los 500 caracteres.',
        ];
    }
}
