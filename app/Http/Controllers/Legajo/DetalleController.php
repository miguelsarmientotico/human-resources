<?php

namespace App\Http\Controllers\Legajo;

use Exception;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RolInformacionDocumentoLegajo;
use App\Models\Persona;
use App\Models\DocumentoIdentidad;
use App\Models\TipoCategoria;
use App\Models\TipoReconocimiento;
use App\Models\Historial;
use App\Models\Ingreso;
use App\Models\Reconocimiento;
use App\Models\Rol;
use App\Models\InformacionRol;
use App\Models\TipoPeriodo;
use App\Models\TipoPuestoLaborale;
use App\Models\PatrimonioConceptoInformacionRol;
use App\Models\Ubicacion;
use App\Models\Dependencia;
use App\Models\TipoMovimiento;
use App\Models\TipoTrabajador;
use App\Models\CondicionTrabajador;
use App\Models\CategoriaTrabajador;
use App\Models\DocumentoPatrimonioConcepto;
use App\Models\LeyIngreso;
use App\Models\PatrimonioConcepto;
use App\Models\PatrimonioConceptosInformacionRoles;

use App\Models\TrabajadorDetalle;
use App\Models\DocenteDetalle;
use App\Models\AdministrativoDetalle;
use App\Models\OtroDetalle;
use App\Models\DocenteContratado;
use App\Models\DocenteExtraordinario;
use App\Models\DocenteNombrado;
use App\Models\AdministrativoNombrado;
use App\Models\AdministrativoCas;
use App\Models\AdministrativoPlazoFijo;
use App\Models\DocenteNombradoCategoria;
use App\Models\DocenteNombradoRegimen;
use App\Models\DocenteContratadoModalidad;
use App\Models\DocenteContratadoClasificacion;
use App\Models\DocenteExtraordinarioModalidad;
use App\Models\DocenteExtraordinarioTiempo;
use App\Models\AdministrativoNombradoIngreso;
use App\Models\AdministrativoNombradoGrupoOcupacional;
use App\Models\AdministrativoNombradoNivelRemunerativo;
use App\Models\AdministrativoCasIngreso;
use App\Models\AdministrativoPlazoFijoIngreso;
use App\Models\AdministrativoPlazoFijoGrupoOcupacional;
use App\Models\AdministrativoPlazoFijoNivelRemunerativo;
use App\Models\OtroJefePracticaTiempo;
use App\Models\OtroSnpIngreso;
use App\Models\TipoDetalle;
use App\Models\ContratoDetalle;
use App\Models\UbicacionDependenciaHistoriale;
use App\Models\Detalle;
use Inertia\Inertia;

class DetalleController extends Controller
{

    public function createPuesto(Persona $persona)
    {
        $rol_informacion_documento_legajo = null;
        return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Detalle/Detalle', compact('persona', 'rol_informacion_documento_legajo'));
    }

    public function updatePuesto(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
    {
        $rol_informacion_documento_legajo->load('contrato_detalles');
        $persona = Persona::where('id', $rol_informacion_documento_legajo->persona_id)->first();
        return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Detalle/Detalle', compact('persona', 'rol_informacion_documento_legajo'));
    }

    public function findAll(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/Listar');
        }
        //where('tipo_trabajador', 'like', '%' . $request->filter . '%')
        $query = RolInformacionDocumentoLegajo::select('*')
            ->where('id', 'like', '%' . $request->filter . '%')
            ->with('informacion_rol')
            ->with('tipo_trabajador')
            ->with('condicion_trabajador')
            ->with('categoria_trabajador')
            ->with('tipo_puesto_laboral')
            ->with('dependencia')
            ->with('ubicacion')
            ->where('persona_id', $request->persona_id)
            ->orderBy('id', 'DESC');
        //$query = RolInformacionDocumentoLegajo::where('rol_id', 'like', '%' . $request->filter . '%')
        //->orderBy('id', 'ASC');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        } else {
            $query = $query->withTrashed();
        }

        return $query->paginate($request->size);
    }

    public function show(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
    {
        $rol_usuarios = null;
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
        return Inertia::render('Escalafon/RolInformacionDocumentoLegajos/NuevoMostrar', compact('rol_informacion_documento_legajo', 'rol_usuarios'));
    }

    //public function create(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
    public function create()
    {
        $rol_usuarios = null;
        $rol_informacion_documento_legajo = null;
        return Inertia::render(
            'Escalafon/RolInformacionDocumentoLegajos/NuevoMostrar',
            compact(
                'rol_informacion_documento_legajo',
                'persona'
            )
        );
    }

    public function store(Request $request)
    {
        try {
            $rol_informacion_documento_legajo = new RolInformacionDocumentoLegajo;
            $rol_informacion_documento_legajo->persona_id = $request->persona_id;
            $rol_informacion_documento_legajo->codigo = $request->codigo;
            $rol_informacion_documento_legajo->estado = $request->estado;
            $rol_informacion_documento_legajo->tipo_trabajador_id = $request->tipo_trabajador;
            $rol_informacion_documento_legajo->tipo_contrato_id = $request->tipo_contrato;
            $rol_informacion_documento_legajo->tipo_puesto_laboral_id = $request->puesto_laboral;
            $rol_informacion_documento_legajo->es_jefe = $request->es_jefe;
            $rol_informacion_documento_legajo->save();
            $tipo_detalles = TipoDetalle::where('tipo_contrato_id', $request->tipo_contrato)->get();
            foreach ($tipo_detalles as $tipo_detalle) {
                $detalle = new ContratoDetalle();
                $detalle->tipo_detalle_id = $tipo_detalle->id;
                $detalle->detalle_id = $request->input($tipo_detalle->id);
                $detalle->rol_informacion_documento_legajo_id = $rol_informacion_documento_legajo->id;
                $detalle->save();
            }
            return response()->json($rol_informacion_documento_legajo);
        } catch (Exception $e) {
            return null;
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
    }

    public function update(Request $request, RolInformacionDocumentoLegajo $id)
    {
        try {
            $rol_informacion_documento_legajo = $id;
            $contrato_detalles = ContratoDetalle::where('rol_informacion_documento_legajo_id', $rol_informacion_documento_legajo->id)->get();
            foreach ($contrato_detalles as $contrato_detalle) {
                $contrato_detalle->delete();
            }
            $rol_informacion_documento_legajo->persona_id = $request->persona_id;
            $rol_informacion_documento_legajo->codigo = $request->codigo;
            $rol_informacion_documento_legajo->estado = $request->estado;
            $rol_informacion_documento_legajo->tipo_trabajador_id = $request->tipo_trabajador;
            $rol_informacion_documento_legajo->tipo_contrato_id = $request->tipo_contrato;
            $rol_informacion_documento_legajo->tipo_puesto_laboral_id = $request->puesto_laboral;
            $rol_informacion_documento_legajo->es_jefe = $request->es_jefe;
            $rol_informacion_documento_legajo->update();
            $tipo_detalles = TipoDetalle::where('tipo_contrato_id', $request->tipo_contrato)->get();
            foreach ($tipo_detalles as $tipo_detalle) {
                $detalle = new ContratoDetalle();
                $detalle->tipo_detalle_id = $tipo_detalle->id;
                $detalle->detalle_id = $request->input($tipo_detalle->id);
                $detalle->rol_informacion_documento_legajo_id = $rol_informacion_documento_legajo->id;
                $detalle->save();
            }
            return response()->json($rol_informacion_documento_legajo);
        } catch (Exception $e) {
            dd($e);
            return null;
        }
    }

    public function ubicacionDetalle($id)
    {
        try {
            $ubicacion_dependencias = UbicacionDependenciaHistoriale::withTrashed()
                ->where('rol_informacion_documento_legajo_id', $id)
                ->with('dependencia', 'ubicacion')
                ->orderBy('id', 'desc')
                ->get();
            return response()->json($ubicacion_dependencias);
        } catch (Exception $e) {
            dd($e);
            return null;
        }
    }

    public function ubicacionStore(Request $request)
    {
        try {
            $ubicacion_dependencia = new UbicacionDependenciaHistoriale();
            $ubicacion_dependencia->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;
            $ubicacion_dependencia->ubicacion_id = $request->ubicacion;
            $ubicacion_dependencia->dependencia_id = $request->dependencia;
            $ubicacion_dependencia->fecha_inicio = $request->fecha_inicio;
            if ($request->fecha_fin) {
                $ubicacion_dependencia->fecha_fin = $request->fecha_fin;
            }
            $ubicacion_dependencia->save();
            return response()->json($ubicacion_dependencia);
        } catch (Exception $e) {
            dd($e);
            return null;
        }
    }

    public function ubicacionDestroy(UbicacionDependenciaHistoriale $ubicacion_dependencia_historial)
    {
        if ($ubicacion_dependencia_historial->delete()) {

            $result = ['successMessage' => 'eliminado con exito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar Patrimonio Concepto'];
        }

        return redirect()->back()->with($result);
    }

    public function ubicacionRestore($id)
    {
        try {
            $rol_informacion_documento_legajo = UbicacionDependenciaHistoriale::withTrashed()->findOrFail($id);
            $rol_informacion_documento_legajo->restore();
            $result = ['successMessage' => 'Ubicacion restaurada con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar la ubicacion'];
        }
        return redirect()->back()->with($result);
    }

    public function destroy(PatrimonioConceptoInformacionRol $concepto)
    {
        // \Log::info("Ley a eliminar".$concepto);
        // dd($leye);
        $id = $concepto->rol_informacion_documento_legajo_id;
        if ($concepto->delete()) {

            $result = ['successMessage' => 'eliminado con exito'];
        } else {
            $result = ['errorMessage' => 'No se pudo eliminar Patrimonio Concepto'];
        }

        return redirect()->back()->with($result);
    }

    // ELIMINIACION ::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::

    public function listarPatrimonioConcepto(Request $request, PatrimonioConceptoInformacionRol $concepto)
    {

        // \Log::info("concepto".$concepto);
        $documento_patrimonio_seleccion_actual = PatrimonioConceptosInformacionRoles::select("documento_patrimonio_conceptos.id", "documento_patrimonio_conceptos.descripcion", "documento_patrimonio_conceptos.enlace_documento")
            ->join("patrimonio_conceptos", "patrimonio_conceptos_informacion_roles.patrimonio_concepto_id", "patrimonio_conceptos.id")
            ->join("documento_patrimonio_conceptos", "patrimonio_conceptos.documento_patrimonio_concepto_id", "documento_patrimonio_conceptos.id")
            ->where('rol_informacion_documento_legajo_id', $concepto->rol_informacion_documento_legajo_id)
            ->where('patrimonio_conceptos_informacion_roles.flag', false)
            ->groupBy('documento_patrimonio_conceptos.id')
            ->groupBy('documento_patrimonio_conceptos.descripcion')
            ->groupBy('documento_patrimonio_conceptos.enlace_documento')
            ->get();
        // \Log::info("lista 1".$documento_patrimonio_seleccion_actual);
        $newData = $request->all();
        $form = json_decode($newData['listaDocPatriConcepto']);

        if ($concepto->delete()) {
            // $result = ['successMessage' => 'eliminado con exito'];
        } else {
            // $result = ['errorMessage' => 'No se pudo eliminar Patrimonio Concepto'];
        }
        // \Log::info("form".$form);
        $lista_patrimonio_concepto = PatrimonioConceptoInformacionRol::select('patrimonio_conceptos_informacion_roles.id', 'patrimonio_conceptos_informacion_roles.flag', 'patrimonio_conceptos.descripcion', 'patrimonio_conceptos.monto', 'patrimonio_conceptos.descripcion', 'tipo_movimientos.razon')
            ->join('patrimonio_conceptos', 'patrimonio_conceptos_informacion_roles.patrimonio_concepto_id', '=', 'patrimonio_conceptos.id')
            ->join('tipo_movimientos', 'patrimonio_conceptos.tipo_movimiento_id', '=', 'tipo_movimientos.id')
            ->where('rol_informacion_documento_legajo_id', '=', $concepto->rol_informacion_documento_legajo_id)->get();



        $listaTemp = collect([]);

        foreach ($form as $i => $df) {
            $x = (object) array(
                'id' => trim($df->id),
                'descripcion' => trim($df->descripcion),
                'enlace_documento' => trim($df->enlace_documento)
            );
            $listaTemp->push($x);
        }
        foreach ($documento_patrimonio_seleccion_actual as $i => $dp) {
            $listaTemp->push($dp);
        }
        \Log::info("lista Temporal" . $listaTemp);


        // $documento_patrimonio_seleccion_actual = DocumentoPatrimonioConcepto::where('id',$concepto->id)
        // ->get();
        $documento_patrimonio_seleccion_actual = ($documento_patrimonio_seleccion_actual->count() != 0) ? $documento_patrimonio_seleccion_actual : [];
        $lista_patrimonio_concepto = ($lista_patrimonio_concepto->count() != 0) ? $lista_patrimonio_concepto : [];
        $listaTemp = ($listaTemp->count() != 0) ? $listaTemp : [];


        return response()->json(['lista_patrimonio_concepto' => $lista_patrimonio_concepto, 'documento_patrimonio_seleccion_actual' => $listaTemp]);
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
        // return redirect()->back()->with($result);
    }

    public function restore($id)
    {
        try {
            $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::withTrashed()->findOrFail($id);
            $rol_informacion_documento_legajo->restore();
            $result = ['successMessage' => 'Area restaurada con éxito'];
        } catch (\Exception $e) {
            $result = ['errorMessage' => 'No se pudo restaurar el area'];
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
        return redirect()->back()->with($result);
    }

    public function personas(Persona $persona)
    {
        $rol_usuarios = null;
        $rol_informacion_documento_legajo = null;
        return Inertia::render(
            'Escalafon/RolInformacionDocumentoLegajos/Personas/NuevoMostrar',
            compact(
                'rol_informacion_documento_legajo',
                'rol_usuarios',
                'persona'
            )
        );
    }

    public function rolinformaciondocumentolegajopersona(Persona $persona)
    {
        $rol_informacion_documento_legajos = RolInformacionDocumentoLegajo::select('*')
            ->with('informacion_rol')
            ->with('tipo_trabajador')
            ->with('condicion_trabajador')
            ->with('categoria_trabajador')
            ->with('dependencia')
            ->with('ubicacion')
            ->where('persona_id', $persona->id)
            ->orderby('id', 'asc')->get();

        $roles = Rol::select('id', 'name')
            ->orderBy('id', 'ASC')
            ->get();

        $rol_usuarios = null;

        $documento_identidad = DocumentoIdentidad::select('*')
            ->where('persona_id', $persona->id)
            ->first();

        return inertia::render(
            'Escalafon/RolInformacionDocumentoLegajos/ListarEspecifico',
            compact(
                'persona',
                'rol_informacion_documento_legajos',
                'roles',
                'documento_identidad',
                'rol_usuarios'
            )
        );
    }
    // Creando Patrimonio Conceptos ::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
    public function rolinformaciondocumentolegajoPatrimonioConceptocreate(Request $request)
    {
        $this->validate($request, [
            'patrimonioForm' => 'required',
        ]);
        $newData = $request->all();
        $form = json_decode($newData['patrimonioForm']);


        $documento_patrimonio_seleccion_actual = PatrimonioConceptosInformacionRoles::select("documento_patrimonio_conceptos.descripcion")
            ->join("patrimonio_conceptos", "patrimonio_conceptos_informacion_roles.patrimonio_concepto_id", "patrimonio_conceptos.id")
            ->join("documento_patrimonio_conceptos", "patrimonio_conceptos.documento_patrimonio_concepto_id", "documento_patrimonio_conceptos.id")
            ->where('rol_informacion_documento_legajo_id', $form->rol_informacion_documento_legajo_id)
            ->where('flag', false)
            ->groupBy('documento_patrimonio_conceptos.descripcion')
            ->get();

        $documento_patrimonio_concepto_planillas = DocumentoPatrimonioConcepto::where('id', '!=', $form->select_id->id)
            ->where('nivel', '!=', $form->select_id->nivel)
            ->where('id', '!=', $form->documento_patrimonio_concepto)
            ->whereNotIn('documento_patrimonio_conceptos.descripcion', $documento_patrimonio_seleccion_actual)
            ->orderBy('descripcion', 'ASC')
            ->get();
        // dd($documento_patrimonio_concepto_planillas);
        // \Log::info("nuevo".$documento_patrimonio_concepto_planillas);



        $list_patrimonio_concepto = PatrimonioConcepto::select('*')
            ->where("documento_patrimonio_concepto_id", $form->documento_patrimonio_concepto)
            ->get();
        foreach ($list_patrimonio_concepto as $i => $df) {
            $patrimonio_concepto_informes_roles = new PatrimonioConceptosInformacionRoles;
            $patrimonio_concepto_informes_roles->rol_informacion_documento_legajo_id = $form->rol_informacion_documento_legajo_id;
            $patrimonio_concepto_informes_roles->patrimonio_concepto_id = $df->id;
            $patrimonio_concepto_informes_roles->flag = false;
            $patrimonio_concepto_informes_roles->save();
            // \Log::info("Creado".$patrimonio_concepto_informes_roles);
        }

        $lista_patrimonio_concepto = PatrimonioConceptoInformacionRol::select('patrimonio_conceptos_informacion_roles.id', 'patrimonio_conceptos_informacion_roles.flag', 'patrimonio_conceptos.descripcion', 'patrimonio_conceptos.monto', 'patrimonio_conceptos.descripcion', 'tipo_movimientos.razon')
            ->join('patrimonio_conceptos', 'patrimonio_conceptos_informacion_roles.patrimonio_concepto_id', '=', 'patrimonio_conceptos.id')
            ->join('tipo_movimientos', 'patrimonio_conceptos.tipo_movimiento_id', '=', 'tipo_movimientos.id')
            ->where('rol_informacion_documento_legajo_id', '=', $form->rol_informacion_documento_legajo_id)->get();

        $msg = "Patrimonio Concepto registrado exitosamente!";



        return response()->json(['mensaje' => $msg, 'status' => true, 'lista_patrimonio_concepto' => $lista_patrimonio_concepto, 'documento_patrimonio_concepto_planillas' => $documento_patrimonio_concepto_planillas]);
        // dd($form);
    }


    public function destroyley(Request $leye)
    {
        \Log::info("Ley a eliminar" . $leye);
        // if ($leye->delete()) {
        //   $result = ['successMessage' => 'Historial eliminada con éxito'];
        // } else {
        //   $result = ['errorMessage' => 'No se pudo eliminar el Historial'];
        // }

        // return redirect()->back()->with($result);
    }
    public function rolinformaciondocumentolegajopersonacreate(Persona $persona)
    {

        //$tipos_trabajadores = TrabajadorDetalle::with('tipo_trabajador')->get();
        $tipo_trabajadores = TrabajadorDetalle::tipo_trabajadores();
        $tipo_docentes = DocenteDetalle::tipo_docentes();
        $tipo_administrativos = AdministrativoDetalle::tipo_administrativos();
        $tipo_otros = OtroDetalle::tipo_otros();

        //$tipo_trabajadores = TipoTrabajador::select('id', 'nombre')->get();
        $condicion_trabajadores = CondicionTrabajador::select('id', 'nombre', 'tipo_trabajador_id')->get();
        $categoria_trabajadores = CategoriaTrabajador::select('id', 'nombre', 'condicion_trabajador_id')->get();

        $docente_nombrado_categorias = DocenteNombradoCategoria::all();
        $docente_nombrado_regimenes = DocenteNombradoRegimen::all();

        $docente_contratado_modalidades = DocenteContratadoModalidad::all();
        $docente_contratado_clasificaciones = DocenteContratadoClasificacion::all();

        $docente_extraordinario_modalidades = DocenteExtraordinarioModalidad::all();
        $docente_extraordinario_tiempos = DocenteExtraordinarioTiempo::all();

        $administrativo_nombrado_ingresos = AdministrativoNombradoIngreso::all();
        $administrativo_nombrado_grupo_ocupacionales = AdministrativoNombradoGrupoOcupacional::all();
        $administrativo_nombrado_nivel_remunerativos = AdministrativoNombradoNivelRemunerativo::all();

        $administrativo_cas_ingresos = AdministrativoCasIngreso::all();

        $administrativo_plazo_fijo_ingresos = AdministrativoPlazoFijoIngreso::all();
        $administrativo_plazo_fijo_grupo_ocupacionales = AdministrativoPlazoFijoGrupoOcupacional::all();
        $administrativo_plazo_fijo_nivel_remunerativos = AdministrativoPlazoFijoNivelRemunerativo::all();

        $otro_jefe_practica_tiempos = OtroJefePracticaTiempo::all();
        $otro_snp_ingresos = OtroSnpIngreso::all();



        $dependencias = Dependencia::select('*')->get();
        $ubicaciones = Ubicacion::select('*')
            ->orderBy('nombre', 'ASC')
            ->get();

        $roles = Rol::select('id', 'name', 'tipo_rol_id')
            ->orderBy('name', 'ASC')
            ->get();
        $rol_usuarios = null;
        $tipo_categorias = TipoCategoria::select('*')
            ->orderBy('descripcion', 'ASC')
            ->get();
        $informacion_role = null;

        $documento_patrimonio_concepto = DocumentoPatrimonioConcepto::select('*')
            // ->orderBy('descripcion', 'ASC')
            ->get();
        $tipo_puesto_laborales = TipoPuestoLaborale::select('*')->get();
        // dd($persona);
        return Inertia::render(
            'Escalafon/RolInformacionDocumentoLegajos/NuevoMostrarEspecificoDetalle',
            compact(
                'rol_usuarios',
                'tipo_categorias',
                'tipo_puesto_laborales',
                'roles',
                'condicion_trabajadores',
                'categoria_trabajadores',
                'dependencias',
                'ubicaciones',
                'persona',
                'documento_patrimonio_concepto',
                'tipo_trabajadores',
                'tipo_docentes',
                'tipo_administrativos',
                'docente_nombrado_categorias',
                'docente_nombrado_regimenes',
                'docente_contratado_modalidades',
                'docente_contratado_clasificaciones',
                'docente_extraordinario_modalidades',
                'docente_extraordinario_tiempos',
                'administrativo_nombrado_ingresos',
                'administrativo_nombrado_grupo_ocupacionales',
                'administrativo_nombrado_nivel_remunerativos',
                'administrativo_cas_ingresos',
                'administrativo_plazo_fijo_ingresos',
                'administrativo_plazo_fijo_grupo_ocupacionales',
                'administrativo_plazo_fijo_nivel_remunerativos',
                'otro_jefe_practica_tiempos',
                'otro_snp_ingresos'
            )
        );
    }

    public function rolinformaciondocumentolegajopersonashow(RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
    {
        $rol_informacion_documento_legajo->load('tipo_trabajador', 'condicion_trabajador', 'categoria_trabajador', 'dependencia', 'ubicacion');
        $tipo_trabajadores = TipoTrabajador::select('id', 'nombre')->get();
        $condicion_trabajadores = CondicionTrabajador::select('id', 'nombre', 'tipo_trabajador_id')->get();
        $categoria_trabajadores = CategoriaTrabajador::select('id', 'nombre', 'condicion_trabajador_id')->get();
        $dependencias = Dependencia::select('*')->get();
        $ubicaciones = Ubicacion::select('*')
            ->orderBy('nombre', 'ASC')
            ->get();
        $roles = Rol::select('id', 'name', 'tipo_rol_id')
            ->orderBy('name', 'ASC')
            ->get();
        $rol_usuarios = null;
        $tipo_categorias = TipoCategoria::select('id', 'descripcion')
            ->orderBy('descripcion', 'ASC')
            ->get();
        $persona = Persona::select('*')
            ->where('id', $rol_informacion_documento_legajo->persona_id)
            ->with('documento_identidades.tipo_documento')
            ->first();
        $documento_identidad = DocumentoIdentidad::select('*')
            ->where('persona_id', $persona->id)
            ->first();
        $tipo_periodos = TipoPeriodo::select('id', 'descripcion')
            ->orderBy('descripcion', 'ASC')
            ->get();
        $tipo_reconocimientos = TipoReconocimiento::select('id', 'descripcion')
            ->orderBy('descripcion', 'ASC')
            ->get();
        $informacion_role = InformacionRol::select('*')->where('rol_informacion_documento_legajo_id', $rol_informacion_documento_legajo->id)
            ->first();
        $ley_ingresos = LeyIngreso::select('id', 'descripcion')->get();

        $documento_patrimonio_concepto = DocumentoPatrimonioConcepto::select('*')->get();
        // $patrimonio_concepto = PatrimonioConcepto::select('*')->get();

        $documento_patrimonio_concepto2 = PatrimonioConceptosInformacionRoles::select("*")
            ->where('rol_informacion_documento_legajo_id', $rol_informacion_documento_legajo->id)
            ->join("patrimonio_conceptos", "patrimonio_conceptos_informacion_roles.patrimonio_concepto_id", "patrimonio_conceptos.id")
            ->join("documento_patrimonio_conceptos", "documento_patrimonio_conceptos.id", "patrimonio_conceptos.documento_patrimonio_concepto_id")
            ->first();
        if ($documento_patrimonio_concepto2 == null) {
            $documento_patrimonio_concepto_select = DocumentoPatrimonioConcepto::select("*")
                // ->where("id",$documento_patrimonio_concepto2->id)
                ->orderBy('descripcion', 'ASC')
                ->first();
        } else {
            $documento_patrimonio_concepto_select = DocumentoPatrimonioConcepto::select("*")
                ->where("id", $documento_patrimonio_concepto2->id)
                ->orderBy('descripcion', 'ASC')
                ->first();
        }


        $documento_patrimonio_concepto = DocumentoPatrimonioConcepto::select('*')
            // ->where("id",$documento_patrimonio_concep  to2->id)
            ->orderBy('descripcion', 'ASC')
            ->get();
        // \Log::info("todoo".$documento_patrimonio_concepto_select);


        // select  documento_patrimonio_conceptos.descripcion from patrimonio_conceptos_informacion_roles
        // 	inner join patrimonio_conceptos on patrimonio_conceptos_informacion_roles.patrimonio_concepto_id =  patrimonio_conceptos.id
        // 	inner join documento_patrimonio_conceptos on patrimonio_conceptos.documento_patrimonio_concepto_id = documento_patrimonio_conceptos.id
        // 	where rol_informacion_documento_legajo_id=5278 and flag=false
        // 	group by documento_patrimonio_conceptos.descripcion


        $documento_patrimonio_seleccion_actual = PatrimonioConceptosInformacionRoles::select("documento_patrimonio_conceptos.descripcion")
            ->join("patrimonio_conceptos", "patrimonio_conceptos_informacion_roles.patrimonio_concepto_id", "patrimonio_conceptos.id")
            ->join("documento_patrimonio_conceptos", "patrimonio_conceptos.documento_patrimonio_concepto_id", "documento_patrimonio_conceptos.id")
            ->where('rol_informacion_documento_legajo_id', $rol_informacion_documento_legajo->id)
            ->where('flag', false)
            ->groupBy('documento_patrimonio_conceptos.descripcion')
            ->get();

        $documento_patrimonio_concepto_planillas = DocumentoPatrimonioConcepto::where('id', '!=', $documento_patrimonio_concepto_select->id)
            ->where('nivel', '!=', $documento_patrimonio_concepto_select->nivel)
            ->whereNotIn('documento_patrimonio_conceptos.descripcion', $documento_patrimonio_seleccion_actual)
            ->orderBy('descripcion', 'ASC')
            ->get();

        // \Log::info("message".$documento_patrimonio_concepto_planillas);

        // \Log::info("combo".$documento_patrimonio_concepto_planillas);
        \Log::info("rol_informacion_documento_legajo->id" . $rol_informacion_documento_legajo->id);
        $patrimonio_concepto_informacion_rol = PatrimonioConceptoInformacionRol::where('rol_informacion_documento_legajo_id', $rol_informacion_documento_legajo->id)->first();
        //\Log::info("patrimonio_concepto_informacion_rol".$patrimonio_concepto_informacion_rol);
        $patrimonio_concepto = PatrimonioConcepto::where('id', $patrimonio_concepto_informacion_rol->patrimonio_concepto_id)->get();
        // \Log::info("patrimonio_concepto".$patrimonio_concepto);

        // $lista_patrimonio_concepto = PatrimonioConcepto::where('documento_patrimonio_concepto_id', $patrimonio_concepto[0]->documento_patrimonio_concepto_id)->get();

        // \Log::info("lista_patrimonio_concepto".$lista_patrimonio_concepto);
        // \Log::info("patrimonio antiguo ".$lista_patrimonio_concepto);


        //:::::::::::::::::::::::::::: IDENTIFICADO :::::::::::::::::::::::::::::::::::::::::::

        // select patrimonio_conceptos.descripcion ,patrimonio_conceptos.monto,patrimonio_conceptos.descripcion ,tipo_movimientos.descripcion from patrimonio_conceptos_informacion_roles
        // inner join patrimonio_conceptos on patrimonio_conceptos_informacion_roles.patrimonio_concepto_id = patrimonio_conceptos.id
        // inner join tipo_movimientos on patrimonio_conceptos.tipo_movimiento_id = tipo_movimientos.id
        // where rol_informacion_documento_legajo_id = 5270

        $lista_patrimonio_concepto = PatrimonioConceptoInformacionRol::select('patrimonio_conceptos_informacion_roles.id', 'patrimonio_conceptos_informacion_roles.flag', 'patrimonio_conceptos.descripcion', 'patrimonio_conceptos.monto', 'patrimonio_conceptos.descripcion', 'tipo_movimientos.razon')
            ->join('patrimonio_conceptos', 'patrimonio_conceptos_informacion_roles.patrimonio_concepto_id', '=', 'patrimonio_conceptos.id')
            ->join('tipo_movimientos', 'patrimonio_conceptos.tipo_movimiento_id', '=', 'tipo_movimientos.id')
            ->where('rol_informacion_documento_legajo_id', '=', $rol_informacion_documento_legajo->id)->get();

        // \Log::info("patrimonio nuevo ".$lista_patrimonio_concepto_n);


        //:::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::


        $documento_patrimonio_conceptos = DocumentoPatrimonioConcepto::where('id', $patrimonio_concepto[0]->documento_patrimonio_concepto_id)->first();
        // \Log::info("documento_patrimonio_conceptos".$documento_patrimonio_conceptos);
        $tipo_movimiento = TipoMovimiento::select('id as value', 'descripcion as text')->get();
        $tipo_puesto_laborales = TipoPuestoLaborale::select('*')->get();

        if ($informacion_role == null) {
            return Inertia::render(
                'Escalafon/RolInformacionDocumentoLegajos/NuevoMostrarEspecificoDetalle',
                compact(
                    'rol_informacion_documento_legajo',
                    'informacion_role',
                    'rol_usuarios',
                    'roles',
                    'tipo_categorias',
                    'tipo_puesto_laborales',
                    'persona',
                    'documento_identidad',
                    'tipo_periodos',
                    'tipo_trabajadores',
                    'condicion_trabajadores',
                    'categoria_trabajadores',
                    'dependencias',
                    'ubicaciones',
                    'ley_ingresos',
                    'tipo_reconocimientos',
                    'documento_patrimonio_concepto',
                    'documento_patrimonio_concepto_select',
                    'patrimonio_concepto_informacion_rol',
                    'patrimonio_concepto',
                    'lista_patrimonio_concepto',
                    'documento_patrimonio_conceptos',
                    'tipo_movimiento',
                )
            );
        }
        $historiales = Historial::withTrashed()->select('*')->where('informacion_rol_id', $informacion_role->id)
            ->orderBy('id', 'ASC')->get();
        $reconocimientos = Reconocimiento::withTrashed()->select('*')->where('informacion_rol_id', $informacion_role->id)
            ->orderBy('id', 'ASC')->get();
        $ingresos = Ingreso::withTrashed()->select('*')->with('tipo_ingreso')->where('informacion_rol_id', $informacion_role->id)
            ->orderBy('id', 'ASC')->get();


        // \Log::info("AA".$documento_patrimonio_concepto2);
        //$documento_patrimonio_concepto = DocumentoPatrimonioConcepto::select('*')
        // ->where("id",$documento_patrimonio_concepto2->id)
        // ->orderBy('descripcion', 'ASC')
        // ->get();
        // \Log::info( $documento_patrimonio_concepto);
        //dd($tipo_puesto_laborales);
        return Inertia::render(
            'Escalafon/RolInformacionDocumentoLegajos/NuevoMostrarEspecificoDetalle',
            compact(
                'rol_informacion_documento_legajo',
                'informacion_role',
                'rol_usuarios',
                'roles',
                'tipo_categorias',
                'persona',
                'tipo_trabajadores',
                'tipo_puesto_laborales',
                'condicion_trabajadores',
                'categoria_trabajadores',
                'dependencias',
                'ubicaciones',
                'ley_ingresos',
                'documento_identidad',
                'historiales',
                'ingresos',
                'reconocimientos',
                'tipo_periodos',
                'tipo_reconocimientos',
                'documento_patrimonio_concepto',
                'documento_patrimonio_concepto_select',
                'patrimonio_concepto_informacion_rol',
                'patrimonio_concepto',
                'lista_patrimonio_concepto',
                'documento_patrimonio_conceptos',
                'tipo_movimiento',
                'documento_patrimonio_concepto_planillas'
            )
        );
    }

    public function rolstore(Request $request)
    {
        $input = $request->validate([
            'persona_id' => 'required',
            'codigo' => 'required',
            'estado' => 'required',
            //'tipo_trabajador_id' => 'required',
            //'condicion_trabajador_id' => 'required',
            //'categoria_trabajador_id' => 'required',
            'dependencia_id' => 'required',
            'ubicacion_id' => 'required',
            'es_jefe' => 'required',
        ]);

        $primer_dato = null;
        $segundo_dato = null;
        $tercer_dato = null;

        switch ($request->primer_dato) {
            case 'docente':
                switch ($request->segundo_dato) {
                    case 'nombrado':
                        $tercer_dato = DocenteNombrado::create([
                            'categoria_id' => $request->tercer_dato['categoria_id'],
                            'regimen_id' => $request->tercer_dato['regimen_id'],
                        ]);
                        break;
                    case 'contratado':
                        $tercer_dato = DocenteContratado::create([
                            'clasificacion_id' => $request->tercer_dato['clasificacion_id'],
                            'modalidad_id' => $request->tercer_dato['modalidad_id']
                        ]);
                        break;
                    case 'extraordinario':
                        $tercer_dato = DocenteExtraordinario::create([
                            'modalidad_id' => $request->tercer_dato['modalidad_id'],
                            'tiempo_id' => $request->tercer_dato['tiempo_id']
                        ]);
                        break;
                }
                $segundo_dato = $tercer_dato->docente_detalle()->create();
                break;
            case 'administrativo':
                switch ($request->segundo_dato) {
                    case 'nombrado':
                        $tercer_dato = AdministrativoNombrado::create([
                            'ingreso_id' => $request->tercer_dato['ingreso_id'],
                            'nivel_remunerativo_id' => $request->tercer_dato['nivel_remunerativo_id'],
                            'grupo_ocupacional_id' => $request->tercer_dato['grupo_ocupacional_id']
                        ]);
                        break;
                    case 'cas':
                        $tercer_dato = AdministrativoCas::create([
                            'ingreso_id' => $request->tercer_dato['ingreso_id']
                        ]);
                        break;
                    case 'plazo_fijo':
                        $tercer_dato = AdministrativoPlazoFijo::create([
                            'ingreso_id' => $request->tercer_dato['ingreso_id'],
                            'nivel_remunerativo_id' => $request->tercer_dato['nivel_remunerativo_id'],
                            'grupo_ocupacional_id' => $request->tercer_dato['grupo_ocupacional_id']
                        ]);
                        break;
                }
                $segundo_dato = $tercer_dato->administrativo_detalle()->create();
                break;
            case 'otro':
                switch ($request->segundo_dato) {
                    case 'jefe_practica':
                        $tercer_dato = OtroJefePractica::create([
                            'tiempo_id' => $request->tercer_dato['tiempo_id']
                        ]);
                        break;
                    case 'snp':
                        $tercer_dato = OtroSnp::create([
                            'ingreso_id' => $request->tercer_dato['ingreso_id']
                        ]);
                        break;
                }
                $segundo_dato = $tercer_dato->otro_detalle()->create();
                break;
        }
        $primer_dato = $segundo_dato->trabajador_detalle()->create();
        //dd($primer_dato);


        $rol_informacion_documento_legajo = new RolInformacionDocumentoLegajo;
        $rol_informacion_documento_legajo->codigo = $request->codigo;
        $rol_informacion_documento_legajo->estado = $request->estado;
        //$rol_informacion_documento_legajo->tipo_trabajador_id = $request->tipo_trabajador_id;
        $rol_informacion_documento_legajo->tipo_puesto_laboral_id = $request->tipo_puesto_laboral_id;
        //$rol_informacion_documento_legajo->condicion_trabajador_id = $request->condicion_trabajador_id;
        //$rol_informacion_documento_legajo->categoria_trabajador_id = $request->categoria_trabajador_id;
        $rol_informacion_documento_legajo->dependencia_id = $request->dependencia_id;
        $rol_informacion_documento_legajo->ubicacion_id = $request->ubicacion_id;
        $rol_informacion_documento_legajo->persona_id = $request->persona_id;
        $rol_informacion_documento_legajo->es_jefe = $request->es_jefe;
        $rol_informacion_documento_legajo->ley_id = $request->documento_patrimonio_concepto;
        $rol_informacion_documento_legajo->trabajador_detalle_id = $primer_dato->id;

        //dd($rol_informacion_documento_legajo);

        $list_patrimonio_concepto = PatrimonioConcepto::select('*')
            ->where("documento_patrimonio_concepto_id", $request->documento_patrimonio_concepto)
            ->get();
        // \Log::info($list_patrimonio_concepto);
        //dd($list_patrimonio_concepto);
        if ($rol_informacion_documento_legajo->save()) {
            foreach ($list_patrimonio_concepto as $i => $df) {
                $patrimonio_concepto_informes_roles = new PatrimonioConceptosInformacionRoles;
                $patrimonio_concepto_informes_roles->rol_informacion_documento_legajo_id = $rol_informacion_documento_legajo->id;
                $patrimonio_concepto_informes_roles->patrimonio_concepto_id = $df->id;
                $patrimonio_concepto_informes_roles->flag = true;
                $patrimonio_concepto_informes_roles->save();
                // \Log::info("Creado".$patrimonio_concepto_informes_roles);
            }
            $result = ['successMessage' => 'Puesto Laboral Creado con Exito'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el usuario'];
        }

        $historial_usuario = new HistorialUsuarioController;
        $historial = new Request;
        $historial_t = array(
            "nombre_tabla" => "rol_informacion_documento_legajos",
            "statement" => "insert",
            "element" => $rol_informacion_documento_legajo,
        );
        $historial_usuario->store(json_decode(json_encode($historial_t)));
        $persona = Persona::where("id", $rol_informacion_documento_legajo->persona_id)->first();

        return redirect()->route('escalafon.rolinformaciondocumentolegajopersona', compact('persona'))->with($result);
        //return redirect()->back()->with($result);

        //return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
    }

    public function rolinformacionstore(Request $request)
    {
        $input = $request->validate([
            'horas_semanales' => 'required',
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'rol_informacion_documento_legajo_id' => 'required',
        ]);
        $informacion_role = new InformacionRol;
        $informacion_role->horas_semanales = $request->horas_semanales;
        $informacion_role->fecha_inicio = $request->fecha_inicio;
        $informacion_role->fecha_fin = $request->fecha_fin;
        $informacion_role->observacion = $request->observacion;
        $informacion_role->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;

        if ($informacion_role->save()) {
            $result = ['successMessage' => 'Rol creado Exitosamente'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el usuario'];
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
        $rol_informacion_documento_legajo = RolInformacionDocumentoLegajo::find($informacion_role->rol_informacion_documento_legajo_id);
        $persona = Persona::find($rol_informacion_documento_legajo->persona_id);

        $rol_informacion_documento_legajos = RolInformacionDocumentoLegajo::where('persona_id', 'like', '%' . $persona->id . '%')
            ->orderby('id', 'asc');
        return redirect()->route('escalafon.rolinformaciondocumentolegajopersona', compact('persona'))->with($result);
        //return redirect()->back()->with($result);
        //return inertia::render('Escalafon/RolInformacionDocumentoLegajos/ListarEspecifico', compact('persona', 'rol_informacion_documento_legajos'));
        //return redirect()->back()->with($result);
        //return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
    }

    public function rolupdate(Request $request, RolInformacionDocumentoLegajo $rol_informacion_documento_legajo)
    {
        // foreach ($request as $key => $detalle) {
        //   \Log::info($detalle);
        // }
        //dd($request);
        \Log::info("Request" . $request[0]);
        \Log::info("Rol Informacion" . $rol_informacion_documento_legajo);
        //dd($request[0]);
        // \Log::info($request->);
        // \Log::info($request[1]);

        // $input = $request->validate([
        //   'rol_id' => 'required',
        // ]);
        // \Log::info($rol_informacion_documento_legajo);
        $rol_informacion_documento_legajo->id = $request[0];
        $documento_patrimonio_concepto = PatrimonioConceptosInformacionRoles::select('*')
            ->where("rol_informacion_documento_legajo_id", $rol_informacion_documento_legajo->id)
            ->get();
        // \Log::info($documento_patrimonio_concepto);


        // if($documento_patrimonio_concepto->count()==0){
        //   $list_patrimonio_concepto = PatrimonioConcepto::select('*')
        //   ->where("documento_patrimonio_concepto_id",$request[1])
        //   ->get();
        //   foreach( $list_patrimonio_concepto as $i => $df ) {
        //     $patrimonio_concepto_informes_roles = new PatrimonioConceptosInformacionRoles;
        //     $patrimonio_concepto_informes_roles->rol_informacion_documento_legajo_id = $rol_informacion_documento_legajo->id;
        //     $patrimonio_concepto_informes_roles->patrimonio_concepto_id = $df->id;
        //     $patrimonio_concepto_informes_roles->save();

        //   }
        // }

        $rol_informacion_documento_legajo->id = $request[0];


        if ($rol_informacion_documento_legajo->update()) {
            $result = ['successMessage' => 'Se actualizo el rol informacion documento legajo'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el usuario'];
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
        return redirect()->back()->with($result);

        //return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
    }

    public function rolinformacionupdate(Request $request, InformacionRol $informacion_role)
    {

        $input = $request->validate([
            'codigo' => 'required',
            'estado' => 'required',
            'horas_semanales' => 'required',
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'rol_informacion_documento_legajo_id' => 'required',
        ]);

        $informacion_role->codigo = $request->codigo;
        $informacion_role->estado = $request->estado;
        $informacion_role->horas_semanales = $request->horas_semanales;
        $informacion_role->fecha_inicio = $request->fecha_inicio;
        $informacion_role->fecha_fin = $request->fecha_fin;
        $informacion_role->rol_informacion_documento_legajo_id = $request->rol_informacion_documento_legajo_id;
        $informacion_role->observacion = $request->observacion;

        if ($informacion_role->update()) {
            $result = ['successMessage' => 'Se Actulizo la Informacion'];
        } else {
            $result = ['errorMessage' => 'No se pudo crear el usuario'];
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
        return redirect()->back()->with($result);
        //return redirect()->back()->with($result);
        //return redirect()->route('escalafon.rol_informacion_documento_legajos.index')->with($result);
    }

    public function rol_informacion_documento_legajos($dni)
    {
        $documento_identidad = DocumentoIdentidad::with('persona')->where('numero_documento', $dni)->first();
        if ($documento_identidad != null) {
            $rol_informacion_documento_legajos = RolInformacionDocumentoLegajo::with('categoria_trabajador', 'dependencia')
                ->where('persona_id',  $documento_identidad->persona->id)->get();

            $rol_infos = array();
            foreach ($rol_informacion_documento_legajos as $indice => $rol_info) {
                $rol_infos[$indice]['value'] = $rol_info->id;
                $rol_infos[$indice]['text'] = $rol_info->categoria_trabajador->nombre . " - " . $rol_info->dependencia->nombre;
            }
            return $rol_infos;
        }
        return null;
    }

    public function ubicacionUpdate(UbicacionDependenciaHistoriale $ubicacion_dependencia_historial, Request $request)
    {
        $data = $request->only([
            'es_principal',
            'es_actual',
        ]);
        $query = UbicacionDependenciaHistoriale::where('rol_informacion_documento_legajo_id', $ubicacion_dependencia_historial->rol_informacion_documento_legajo_id)
            ->where('id', '!=', $ubicacion_dependencia_historial->id);
        if (isset($data['es_principal'])) {
            $query->update(['es_principal' => false]);
        }
        if (isset($data['es_actual'])) {
            $query->update(['es_actual' => false]);
        }
        $ubicacion_dependencia_historial->update($data);
    }
}
