<?php

namespace App\Domains\Events\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

use App\Domains\Events\Enums\EventBranch;
use App\Domains\Events\Enums\EventCategory;

class StoreEventCategoriesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categories'               => 'required|array|min:1',
            'categories.*.name'        => 'required|string|max:255',
            'categories.*.category'    => ['required', Rule::in(EventCategory::all())],
            'categories.*.branch'      => ['required', Rule::in(EventBranch::all())],
            'categories.*.distance'    => 'required|numeric|min:0.1',
            'categories.*.description' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'categories.required'            => 'Debe agregar al menos una categoría.',
            'categories.min'                 => 'Debe agregar al menos una categoría.',
            'categories.*.name.required'     => 'El nombre de la categoría es obligatorio.',
            'categories.*.name.max'          => 'El nombre de la categoría no debe superar los 255 caracteres.',
            'categories.*.category.required' => 'La categoría es obligatoria.',
            'categories.*.category.in'       => 'La categoría seleccionada no es válida.',
            'categories.*.branch.required'   => 'La rama es obligatoria.',
            'categories.*.branch.in'         => 'La rama seleccionada no es válida.',
            'categories.*.distance.required' => 'La distancia es obligatoria.',
            'categories.*.distance.numeric'  => 'La distancia debe ser un número.',
            'categories.*.distance.min'      => 'La distancia debe ser mayor a 0.',
            'categories.*.description.max'   => 'La descripción no debe superar los 500 caracteres.',
        ];
    }
}
