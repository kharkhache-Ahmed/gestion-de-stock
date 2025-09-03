<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
            "nom" => "required",
            "reference" => "required",
            "nombre_de_serie" => "required",
            "date_d_achat" => "required|date",
            "marque" => "nullable|string",
            "model" => "nullable|string",
            "prix_d_achat" => "nullable|numeric|min:0",
            "marche_id" => "required",
            "image" => "nullable|image|mimes:png,jpg,jpeg,svg|max:1024",
        ];
    }
}
