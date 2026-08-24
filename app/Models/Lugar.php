<?php

namespace App\Models;

class Lugar
{
    public static function obtenerTodos()
    {
        $ruta = storage_path('app/lugares.json');

        $json = file_get_contents($ruta);

        return json_decode($json, true);
    }

    public static function buscarPorId($id)
    {
        $lugares = self::obtenerTodos();

        foreach ($lugares as $lugar) {
            if ($lugar['id'] == $id) {
                return $lugar;
            }
        }

        return null;
    }
}
