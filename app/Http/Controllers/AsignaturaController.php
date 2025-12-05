<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;

class AsignaturaController extends Controller
{
    public function crear()
    {
        Asignatura::create([
            'nombre' => 'Inteligencia Artificial',
            'nivel' => 'Avanzado',
        ]);

        Asignatura::create([
            'nombre' => 'Base de Datos',
            'nivel' => 'Intermedio',
        ]);

        return "Registros creados exitosamente.";
    }

    public function listar()
    {
        $asignaturas = Asignatura::all();

        $texto = "";
        foreach ($asignaturas as $a) {
            $texto .= "ID {$a->id} - {$a->nombre} ({$a->nivel})\n";
        }

        return nl2br($texto);
    }
}
