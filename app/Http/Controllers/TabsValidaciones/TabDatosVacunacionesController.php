<?php

namespace App\Http\Controllers\TabsValidaciones;

use App\Http\Controllers\Controller;
use App\Models\InfoVacuna;
use App\Models\TempInfoVacuna;
use Illuminate\Http\Request;
use App\Models\Validacione;
use App\Models\InfoValidacion;
use App\Models\TipoVacuna;
use App\Models\TipoValidacione;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class TabDatosVacunacionesController extends Controller
{
  public function finalizar(InfoValidacion $info_validacion)
  {
    try {
      $info_validacion->observacion = null;
      $info_validacion->update();
    } catch (\Exception $e) {
    }
    $validacion = Validacione::select('*')
      ->where('id', $info_validacion->validacion_id)
      ->with('persona')
      ->first();

    $temp_info_vacunas = TempInfoVacuna::select('*')
      ->where('info_validacion_id', $info_validacion->id)
      ->get();
    $info_vacunas = InfoVacuna::select('*')
      ->where('persona_id', $validacion->persona->id)
      ->get();

    $index = 0;
    foreach ($info_vacunas as $info_vacuna) {
      if (isset($temp_info_vacunas[$index])) {
        $info_vacuna->persona_id = $validacion->persona->id;
        $info_vacuna->tipo_vacuna_id = $temp_info_vacunas[$index]->tipo_vacuna_id;
        $info_vacuna->fecha_vacuna = $temp_info_vacunas[$index]->fecha_vacuna;
        $info_vacuna->numero_dosis = $temp_info_vacunas[$index]->numero_dosis;
        $info_vacuna->fabricante_lote = $temp_info_vacunas[$index]->fabricante_lote;
        $info_vacuna->lugar_direccion = $temp_info_vacunas[$index]->lugar_direccion;
        $info_vacuna->documento_legajo_id = $temp_info_vacunas[$index]->documento_legajo_id;
        if ($info_vacuna->update()) {
          $result = ['successMessage' => 'Dependencia eliminada con éxito'];
        } else {
          $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
        }
      } else {
        if ($info_vacuna->delete()) {
          $result = ['successMessage' => 'Dependencia eliminada con éxito'];
        } else {
          $result = ['errorMessage' => 'No se pudo eliminar el Dependencia'];
        }
      }
      $index++;
    }

    $info_vacuna = new InfoVacuna();
    while (isset($temp_info_vacunas[$index])) {
      $info_vacuna->persona_id = $validacion->persona->id;
      $info_vacuna->tipo_vacuna_id = $temp_info_vacunas[$index]->tipo_vacuna_id;
      $info_vacuna->fecha_vacuna = $temp_info_vacunas[$index]->fecha_vacuna;
      $info_vacuna->numero_dosis = $temp_info_vacunas[$index]->numero_dosis;
      $info_vacuna->fabricante_lote = $temp_info_vacunas[$index]->fabricante_lote;
      $info_vacuna->lugar_direccion = $temp_info_vacunas[$index]->lugar_direccion;
      $info_vacuna->documento_legajo_id = $temp_info_vacunas[$index]->documento_legajo_id;
      if ($info_vacuna->save()) {
        $result = ['successMessage' => 'TempDatoPersonale creada con éxito'];
      } else {
        $result = ['errorMessage' => 'No se pudo crear el TempDatoPersonale'];
      }
      $index++;
    }
  }
}
