<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function index()
    {
        return view('contacto');
    }
    public function enviar(Request $request)
    {
    $datos = $request->validate([
        'nombre' => 'required',
        'email' => 'required|email',
        'mensaje' => 'required',
    ]);

        return "Mensaje recibido de {$datos['nombre']} ({$datos['email']}): {$datos['mensaje']}";
    }
}
