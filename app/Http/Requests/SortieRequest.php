<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SortieRequest extends FormRequest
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
            "article_id" => "required",
            "localisation_id" => "required",
            "date_de_sortie" => "required|date",
            "quantite_envoyee" => "required|numeric|min:1",
            "employee_id" => "required",
        ];
    }
}
