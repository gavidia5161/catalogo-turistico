<?php

namespace App\Http\Controllers;

use App\Models\Lugar;

class LugarController extends Controller
{
    public function index()
    {
        $lugares = Lugar::obtenerTodos();

        return view('lugares.index', compact('lugares'));
    }

public function show($id)
{
    $lugar = Lugar::buscarPorId($id);

    if ($lugar === null) {
        abort(404, 'Lugar no encontrado.');
    }

    return view('lugares.show', compact('lugar'));
}
}
