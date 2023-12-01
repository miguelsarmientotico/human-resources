<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InformacionRol;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\CargoLaboral;
use App\Models\TipoCategoria;
use App\Models\DocumentoIdentidad;
use App\Models\Vacaciones;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class InformacionRolController extends Controller
{
    public function index(Request $request)
    {
        if(!$request->has('page')){
            return Inertia::render('Escalafon/InformacionRoles/ListarEspecifico');
        }

        $query = InformacionRol::where('rol_informacion_documento_legajo_id', $request->rol)
            ->orderBy('id', 'ASC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        else {
            $query = $query->withTrashed();
        }

        return $query->paginate($request->size);
    }

    public function show(RolInformacionDocumentoLegajo $informacion_role ){
        $rol_informacion_documento_legajo = $informacion_role;
        $cargo_laborales = CargoLaboral::select('id', 'nombre' )
            ->orderBy('nombre', 'ASC')
            ->get();
        $tipo_categorias = TipoCategoria::select('id', 'descripcion')
            ->orderBy('descripcion', 'ASC')
            ->get();
        $historial_usuario = new HistorialUsuarioController;
        $historial = new Request;
        $historial_t = array(
            "nombre_tabla" => "informacion_roles",
            "statement" => "view",
            "element" => $informacion_role,
        );
        $historial_usuario->store(json_decode(json_encode($historial_t)));
        return Inertia::render('Escalafon/InformacionRoles/NuevoMostrar', compact(
            'cargo_laborales',
            'tipo_categorias',
            'rol_informacion_documento_legajo',
        ));
    }

    public function createSpecific(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
    {
        $rol_informacion_documento_legajo->load('persona', 'tipo_trabajador');
        return Inertia::render('Escalafon/InformacionRoles/NuevoMostrarEspecifico', compact('rol_informacion_documento_legajo'));
    }
    public function showSpecific(InformacionRol $informacion_role ){
        $informacion_role->load('rol_informacion_documento_legajo.persona');
        $rol_informacion_documento_legajo =$informacion_role->rol_informacion_documento_legajo;
        $rol_informacion_documento_legajo->load('persona', 'tipo_trabajador', 'condicion_trabajador', 'categoria_trabajador', 'dependencia', 'ubicacion');
        return Inertia::render('Escalafon/InformacionRoles/NuevoMostrarEspecifico', compact('informacion_role', 'rol_informacion_documento_legajo'));
    }

    public function create()
    {
        $informacion_rol = null;
        return Inertia::render('Escalafon/InformacionRoles/NuevoMostrarEspecifico', compact('informacion_rol'));
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'horas_semanales' => 'required',
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'rol_informacion_documento_legajo_id' => 'required',
        ]);
        try {
            DB::beginTransaction();
            $informacion_rol = new InformacionRol;
            $informacion_rol->horas_semanales = $request->horas_semanales;
            $informacion_rol->fecha_inicio = $request->fecha_inicio;
            $informacion_rol->fecha_fin = $request->fecha_fin;
            $informacion_rol->observacion = $request->observacion;
            $informacion_rol->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;
            $informacion_rol->save();

            $contrato = RolInformacionDocumentoLegajo::find($request->rol_informacion_documento_legajo_id);
            $contrato->meses_trabajados += $request->dias_trabajo;
            // Log::info($contrato->meses_trabajados);
            if($contrato->meses_trabajados >= 365){
                $vacaciones = new Vacaciones;
                // Log::info($informacion_rol->fecha_fin);
                $vacaciones->fecha_inicio = date("Y-m-d", strtotime($informacion_rol->fecha_fin . " +1 day"));
                if($contrato->meses_trabajados > 365){
                    $diferencia = $contrato->meses_trabajados - 365;
                    $vacaciones->fecha_inicio = date("Y-m-d", strtotime($vacaciones->fecha_inicio . " -". $diferencia ." day"));
                }
                // Log::info($vacaciones->fecha_inicio);
                $vacaciones->fecha_fin = date("Y-m-d", strtotime($vacaciones->fecha_inicio . " +2 year"));
                // Log::info($vacaciones->fecha_fin);
                $vacaciones->dias_acumulados = 30;
                $vacaciones->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;
                $vacaciones->estado = 'Pendiente';
                $vacaciones->save();
                $contrato->meses_trabajados -= 365;
                // Log::info($contrato->meses_trabajados);
            }
            $contrato->update();
            DB::commit();
            $result = ['successMessage' => 'Adenda creada con éxito'];
        } catch (\Exception $e) {
            DB::rollBack();
            $result = ['errorMessage' => 'No se pudo crear la Adenda'];
            Log::error('InformacionRolController@store, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
        }

      /*
      $historial_usuario = new HistorialUsuarioController;
      $historial = new Request;
      $historial_t = array(
        "nombre_tabla" => "rol_informacion_documento_legajos",
        "statement" => "insert",
        "element" => $rol_informacion_documento_legajo,
      );
      $historial_usuario->store(json_decode(json_encode($historial_t)));
       */
        $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::where('id', $informacion_rol->rol_informacion_documento_legajo_id)
            ->first();
        return redirect()->route('escalafon.puestos_laborales.detalle_rol', $rol_informacion_documento_legajo)->with($result);
    }

    public function update(InformacionRol $informacion_role, Request $request)
    {
        $input = $request->validate([
            'horas_semanales' => 'required',
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'observacion' => 'required',
            'rol_informacion_documento_legajo_id' => 'required',
        ]);
        $informacion_role->horas_semanales = $request->horas_semanales;
        $informacion_role->fecha_inicio = $request->fecha_inicio;
        $informacion_role->fecha_fin = $request->fecha_fin;
        $informacion_role->observacion = $request->observacion;
        $informacion_role->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;

        if ($informacion_role->update()) {
            $result = ['successMessage' => 'Actualizado con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo actualizar'];
        }
    /*
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "rol_informacion_documento_legajos",
      "statement" => "insert",
      "element" => $rol_informacion_documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
     */

        $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::where('id', $informacion_role->rol_informacion_documento_legajo_id)
            ->first();
        return redirect()->route('escalafon.rolinformaciondocumentolegajopersonashow', $rol_informacion_documento_legajo);
    }

    public function destroy($informacion_rol){
        $rol = InformacionRol::where('id', $informacion_rol)->first();
        if ($rol->delete()) {
            $result = ['successMessage' => 'Area eliminada con éxito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar el Area'];
        }

    /*
    $historial_usuario = new HistorialUsuarioController;
    $historial = new Request;
    $historial_t = array(
      "nombre_tabla" => "rol_informacion_documento_legajos",
      "statement" => "insert",
      "element" => $rol_informacion_documento_legajo,
    );
    $historial_usuario->store(json_decode(json_encode($historial_t)));
     */
        return $result;
    }

    public function restore($id)
    {
        try {
            $informacion_rol = InformacionRol::withTrashed()->findOrFail($id);
            $informacion_rol->restore();
            $result = ['successMessage' => 'Area restaurada con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el area'];
            Log::warning('InformacionRolController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());
        }

        return redirect()->back()->with($result);
    }

    public function informacionrolridl(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
        //dd($rol_informacion_documento_legajo);
        $informacion_roles = InformacionRol::where('rol_informacion_documento_legajo_id', 'like', '%' . $rol_informacion_documento_legajo->id . '%')
            ->orderBy('id', 'ASC');
        return Inertia::render('Escalafon/InformacionRoles/ListarEspecifico', compact('rol_informacion_documento_legajo', 'informacion_roles'));
    }

    //public function informacionrolridlcreate(Persona $persona){
    //$tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    //return Inertia::render('Escalafon/Historiales/NuevoMostrarEspecifico', compact('tipo_periodos', 'informacion_role'));
    //}

    //public function informacionrolridlshow(Persona $persona, RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
    //$tipo_periodos = TipoPeriodo::select('id', 'descripcion')->get();
    //return Inertia::render('Escalafon/Historiales/NuevoMostrarEspecifico', compact('tipo_periodos', 'informacion_role', 'rol_informacion_documento_legajo'));
    //}

    public function informacion_roles($dni) {
        $documento_identidad = DocumentoIdentidad::with('persona')->where('numero_documento', $dni)->first();
        if($documento_identidad!=null) {
            $informacion_roles = InformacionRol::with('rol_informacion_documento_legajo.categoria_trabajador', 'rol_informacion_documento_legajo.dependencia')
                ->whereHas('rol_informacion_documento_legajo', function($query) use($documento_identidad) {
                    $query->where('persona_id', $documento_identidad->persona->id);
                })->get();
            $info_roles = array();
            foreach ($informacion_roles as $indice => $info_rol) {
                $info_roles[$indice]['value'] = $info_rol->id;
                $info_roles[$indice]['text'] = $info_rol->rol_informacion_documento_legajo->categoria_trabajador->nombre . " - " .
                    $info_rol->rol_informacion_documento_legajo->dependencia->nombre;
                //$info_roles[$indice]['dep'] = $info_rol->rol_informacion_documento_legajo->dependencia_id;
            }
            return $info_roles;
        }
        return null;
    }

    public function activarInformacionRol(InformacionRol $informacion_role) {
        $informacion_roles = InformacionRol::where('rol_informacion_documento_legajo_id', $informacion_role->rol_informacion_documento_legajo_id)
            ->get();

        foreach($informacion_roles as $informacion_rol){
            if($informacion_rol->id === $informacion_role->id){
                $informacion_rol->estado = true;
            }
            else{
                $informacion_rol->estado = false;
            }
            $informacion_rol->update();
        }
        return redirect()->back();
    }

    public function actual(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo){
        $informacion_rol = InformacionRol::where('rol_informacion_documento_legajo_id', $rol_informacion_documento_legajo->id)->where('estado', true)->first();
        return $informacion_rol;
    }
}
