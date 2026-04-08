<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePqrsRequest;
use App\Models\Pqrs;

class SupportController extends Controller
{
    public function index()
    {
        return view('soporte');
    }

    public function store(StorePqrsRequest $request)
    {
        Pqrs::create([
            'nombres'      => $request->nombres,
            'apellidos'    => $request->apellidos,
            'correo'       => $request->correo,
            'rol'          => $request->rol,
            'tipo_pqrs'    => $request->tipo_pqrs,
            'comentario'   => $request->comentario,
            'ip_remitente' => $request->ip(),
        ]);

        return redirect()->route('soporte')->with('success', '¡Tu mensaje fue enviado con éxito! Nos pondremos en contacto pronto.');
    }
}