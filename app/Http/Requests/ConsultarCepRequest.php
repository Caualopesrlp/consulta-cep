<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ConsultarCepRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cep' => ['required', 'regex:/^\d{5}-?\d{3}$/']
        ];
    }

    public function messages(): array
    {
        return [
            'cep.required' => 'Informe um CEP',
            'cep.regex' => 'O CEP deve conter exatamente 8 números'
        ];
    }
}
