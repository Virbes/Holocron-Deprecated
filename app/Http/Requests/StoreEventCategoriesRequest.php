<?php

namespace App\Http\Requests;

use App\Enums\EventCategory;
use App\Enums\EventBranch;
use Illuminate\Foundation\Http\FormRequest;

class StoreEventCategoriesRequest extends FormRequest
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
            'categories' => ['required', 'array', 'min:1'],
            'categories.*.name' => ['required', 'string', 'max:255'],
            'categories.*.category' => ['required', 'in:' . implode(',', EventCategory::all())],
            'categories.*.branch' => ['required', 'in:' . implode(',', EventBranch::all())],
            'categories.*.distance' => ['required', 'numeric', 'min:0.1'],
            'categories.*.description' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'categories.required' => 'Debe agregar al menos una categoría.',
            'categories.min' => 'Debe agregar al menos una categoría.',
            'categories.*.name.required' => 'El nombre de la categoría es obligatorio.',
            'categories.*.name.max' => 'El nombre de la categoría no debe superar los 255 caracteres.',
            'categories.*.category.required' => 'La categoría es obligatoria.',
            'categories.*.category.in' => 'La categoría seleccionada no es válida.',
            'categories.*.branch.required' => 'La rama es obligatoria.',
            'categories.*.branch.in' => 'La rama seleccionada no es válida.',
            'categories.*.distance.required' => 'La distancia es obligatoria.',
            'categories.*.distance.numeric' => 'La distancia debe ser un número.',
            'categories.*.distance.min' => 'La distancia debe ser mayor a 0.',
            'categories.*.description.max' => 'La descripción no debe superar los 500 caracteres.',
        ];
    }
}