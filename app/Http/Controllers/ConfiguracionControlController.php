<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\ConfiguracionControl;

class ConfiguracionControlController extends Controller
{
    public function show()
    {
        $configuracion = ConfiguracionControl::first();

        return Inertia::render('Control/Configuraciones/Mostrar', compact('configuracion'));
    }
    public function update(Request $request)
    {   
        $configuracion = ConfiguracionControl::first();
        $configuracion->min_entre_marcaciones = $request->min_entre_marcaciones;
        
        if ($configuracion->update()) {
            $result = ['successMessage' => 'Configuración actualizada con éxito','error'=>false];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar la Configuración','error'=>true];
        }

        return $result;
    }
}
