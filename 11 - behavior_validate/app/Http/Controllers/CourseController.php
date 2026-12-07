<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Course;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{

    // validação na controller
    // public function store(Request $request)
    // {
    //     $rules = [
    //         'name' => 'required',
    //         'tutor' => 'required|min:3|max:8',
    //         'email' => 'required|email',
    //     ];
        
    //     $messages = [
    //         'name.required' => 'Por favor, insira o nome do curso',
    //         'tutor.required' => 'Por favor, insira o nome do tutor',
    //         'tutor.min' => 'Por favor, o campo tutor deve ter no minimo 3 caracteres',
    //         'tutor.max' => 'Por favor, o campo tutor deve ter no maximo 8 caracteres',
    //         'email.required' => 'Por favor, insira o email',
    //         'email.email' => 'Por favor, informe um endereço de e-mail que seja válido',
    //     ];

    //     $request->validate($rules, $messages);
    // }

    // validação por injeção de dependencia
    // public function store(Course $request){}

    // validação por facades
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'tutor' => 'required|min:3|max:8',
            'email' => 'required|email',
        ];
        
        $messages = [
            'name.required' => 'Por favor, insira o nome do curso',
            'tutor.required' => 'Por favor, insira o nome do tutor',
            'tutor.min' => 'Por favor, o campo tutor deve ter no minimo 3 caracteres',
            'tutor.max' => 'Por favor, o campo tutor deve ter no maximo 8 caracteres',
            'email.required' => 'Por favor, insira o email',
            'email.email' => 'Por favor, informe um endereço de e-mail que seja válido',
        ];

        $validade = Validator::make($request->all(), $rules, $messages);

        if($validade->fails()){
            return redirect()->route('course.create')->withInput()->withErrors($validade);
        }
    }

}
