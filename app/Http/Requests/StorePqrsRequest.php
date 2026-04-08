<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePqrsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombres'   => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'correo'    => ['required', 'email:rfc', 'max:180'],
            'rol'       => ['required', 'in:Cliente,Socio,Empleado'],
            'tipo_pqrs' => ['required', 'in:Queja,Felicitacion,Recomendacion'],
            'comentario'=> ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.required'    => 'El campo nombres es obligatorio.',
            'nombres.max'         => 'El nombre no puede superar los 100 caracteres.',
            'apellidos.required'  => 'El campo apellidos es obligatorio.',
            'apellidos.max'       => 'Los apellidos no pueden superar los 100 caracteres.',
            'correo.required'     => 'El correo electrónico es obligatorio.',
            'correo.email'        => 'Ingresa un correo electrónico válido.',
            'correo.max'          => 'El correo no puede superar los 180 caracteres.',
            'rol.required'        => 'Debes seleccionar un rol.',
            'rol.in'              => 'El rol seleccionado no es válido.',
            'tipo_pqrs.required'  => 'Debes seleccionar un tipo de PQRS.',
            'tipo_pqrs.in'        => 'El tipo de PQRS seleccionado no es válido.',
            'comentario.required' => 'El comentario es obligatorio.',
            'comentario.min'      => 'El comentario debe tener al menos 10 caracteres.',
            'comentario.max'      => 'El comentario no puede superar los 1000 caracteres.',
        ];
    }
}