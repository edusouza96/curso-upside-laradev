<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Course extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'tutor' => 'required|min:3|max:8',
            'email' => 'required|email',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Por favor, insira o nome do curso',
            'tutor.required' => 'Por favor, insira o nome do tutor',
            'tutor.min' => 'Por favor, o campo tutor deve ter no minimo 3 caracteres',
            'tutor.max' => 'Por favor, o campo tutor deve ter no maximo 8 caracteres',
            'email.required' => 'Por favor, insira o email',
            'email.email' => 'Por favor, informe um endereço de e-mail que seja válido',
        ];
    }
}
