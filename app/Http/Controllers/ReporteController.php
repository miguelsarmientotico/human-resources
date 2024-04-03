<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Persona;
use App\Models\CargoLaboral;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Database\Eloquent\Builder;
use App\Exports\InscritosExport;

use App\Exports\CorreosExport;
use App\Exports\CeprunsaExport;
use App\Exports\IngresantesExport;
use App\Exports\RegularizacionExport;
use App\Models\Validacion;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReporteController extends Controller
{

    public function showDashboard(Request $request)
    {

        // // Personas validadas
        $personas_validaciones = DB::table('validaciones')
            //->select(DB::raw("(CASE WHEN estado_validacion_id = '3' THEN 'Observado' WHEN estado_validacion_id = '2' THEN 'Atendido' ELSE 'Por Atender' END) as labels"), DB::raw("COUNT(*) as datasets" ))
            //->groupBy('estado_validacion_id')
            ->get();
        $personas_validacion_datasets = $personas_validaciones->pluck('datasets')->all();
        $personas_validacion_labels = $personas_validaciones->pluck('labels')->all();


        //Cantidad de personas por sexo
        $personas_sexo = DB::table('personas')
            ->select(DB::raw("(CASE WHEN sexo = 'Masculino' THEN 'Masculino' WHEN sexo = 'Femenino' THEN 'Femenino' ELSE 'No indica' END) as labels"), DB::raw("COUNT(*) as datasets"))
            ->groupBy('sexo')
            ->get();
        \Log::info("Numero Persona" . $personas_sexo);

        $personas_sexo_dataset = $personas_sexo->pluck('datasets')->all();
        $personas_sexo_labels = $personas_sexo->pluck('labels')->all();
        // \Log::info("Data set".$personas_sexo_dataset);
        // \Log::info("Data label".$personas_sexo_labels);


        //Cantidad de Personas por Estado Civil
        $personas_estado_civil = DB::table('personas')
            ->select(
                DB::raw("(CASE WHEN estado_civil = 'Casado' THEN 'Casado' WHEN estado_civil = 'Soltero' THEN 'Soltero' WHEN estado_civil = 'Viudo' THEN 'Viudo' WHEN estado_civil = 'Divorciado' THEN 'Divorciado' WHEN estado_civil = 'Conviviente' THEN 'Conviviente' ELSE 'No indica' END) as labels"),
                DB::raw("COUNT(*) as datasets")
            )
            ->groupBy('estado_civil')
            ->get();

        $personas_estado_civil_dataset = $personas_estado_civil->pluck('datasets')->all();
        $personas_estado_civil_labels = $personas_estado_civil->pluck('labels')->all();

        //Cantidad de personas registradas por dia
        $users_dia = User::select(\DB::raw('DATE(created_at) as labels'), \DB::raw('count(*) as datasets'))
            ->whereDate('created_at', '>', '2023-08-01 00:00:00')
            ->groupBy('labels')
            ->orderBy('labels', 'ASC')
            ->get();

        $users_dia_datasets = $users_dia->pluck('datasets')->all();
        $users_dia_labels = $users_dia->pluck('labels')->all();

        //Cantidad de Personas por Rango de edades

        $personas_categoria_edad = DB::table('personas')
            ->select(DB::raw("(date(now())-fecha_nacimiento)/365 as labels"), DB::raw("count(*) as datasets"))
            ->groupBy('labels')
            ->orderBy('labels', 'ASC')
            ->get();


        $personas_categoria_edad_dataset = $personas_categoria_edad->pluck('datasets')->all();
        $personas_categoria_edad_labels = $personas_categoria_edad->pluck('labels')->all();

        $query2 = collect();
        $inicio = 0;
        $fin = 0;
        $a = collect();
        $b = collect();
        $c = collect();
        for ($i = 0; $i < 100; $i = $i + 10) {

            $query = DB::table('personas')
                ->select("sexo", DB::raw("count((date(now())-fecha_nacimiento)/365) as numero"))
                ->where(DB::raw("(date(now())-fecha_nacimiento)/365"), ">=", $i)
                ->where(DB::raw("(date(now())-fecha_nacimiento)/365"), "<", $i + 10)
                ->groupBy('sexo')
                ->get();
            $inicio = $i;
            $fin = $i + 10 - 1;
            if ($query->count() == 0) {
                $query2->push(["Femenino" => 0, "0" => 0, "1" => "[" . $inicio . ' , ' . $fin . "]"]);
            }
            if ($query->count() == 2) {
            }
            $s = 0;
            $a = collect([]);
            $b = collect([]);
            $c = collect([]);
            // \Log::info($inicio);
            foreach ($query as $key => $detalle) {
                if ($detalle->sexo == 'Femenino') {
                    $a = collect(['Femenino' => $detalle->numero]);
                } else if ($detalle->sexo == 'Masculino') {
                    $b = collect(['Masculino' => $detalle->numero]);
                    $c = collect(['Masculino' => "[" . $inicio . ' , ' . $fin . "]"]);
                    $b = $a->concat($b);
                    $c = $b->concat($c);

                    $query2->push($c);
                }
            }
        }

        $listnodefinidos = collect([]);
        // \Log::info("Lista no definidas :".$listnodefinidos);
        $query3 = $query2->shift();

        // \Log::info("query2 :".$query2);
        //  $listnodefinidos->push($query3->pull('Femenino')+$query3->pull('0'));
        $listnodefinidos = collect([]);
        // \Log::info("Lista no definidas".$listnodefinidos);
        //  \log:Info
        $personas_edad_nodefinidos_dataset = $listnodefinidos;
        $personas_edad_masculino_dataset = $query2->pluck('0')->all();
        //  dd($personas_edad_masculino_dataset);
        //  \Log::info("masculinos :".$personas_edad_masculino_dataset);
        $personas_edad_femenino_dataset = $query2->pluck('Femenino')->all();
        $personas_edad_labels = $query2->pluck('1')->all();

        return Inertia::render('Admin/Dashboard', [
            'personas_sexo_dataset' => $personas_sexo_dataset,
            'personas_sexo_labels' => $personas_sexo_labels,
            'personas_estado_civil_dataset' => $personas_estado_civil_dataset,
            'personas_estado_civil_labels' => $personas_estado_civil_labels,
            'personas_categoria_edad_dataset' => $personas_categoria_edad_dataset,
            'personas_categoria_edad_labels' => $personas_categoria_edad_labels,
            'personas_edad_masculino_dataset' => $personas_edad_masculino_dataset,
            'personas_edad_femenino_dataset' => $personas_edad_femenino_dataset,
            'personas_edad_labels' => $personas_edad_labels,
            'personas_edad_nodefinidos_dataset' => $personas_edad_nodefinidos_dataset,
            'users_dia_datasets' => $users_dia_datasets,
            'users_dia_labels' => $users_dia_labels,
            'personas_validacion_datasets' => $personas_validacion_datasets,
            'personas_validacion_labels' => $personas_validacion_labels,
        ]);
    }

    public function getReporteViewGenerales(Request $request)
    {
        $personas = Persona::select('id as value', 'nombres as text')->get();

        return Inertia::render('Operador/Reportes/Index', [
            'personas' => $personas,
        ]);
    }

    //////////////////////////////////////// Reportes Exel /////////////////////////////////////////////////
    public function getReportePersonas(Request $request)
    {
        //$request->validate(['sexo' => 'required']);


        //$resultados=Persona::with('id','nombres','apellido_paternidad','apellido_maternidad', 'sexo') ->where('sexo', $request->sexo)
        $resultados = Persona::select(
            'nombres',
            'apellido_paterno',
            'apellido_materno',
            'nacionalidad',
            'sexo',
            'fecha_nacimiento',
            'correo_institucional',
            'correo_principal',
            'telefono',
            'celular',
            'estado_civil',
            'grupo_sanguineo',
        )
            ->orderBy('id')
            ->get(); //3=> inscrito


        return $resultados;
    }
    public function getReporteInscritos(Request $request)
    {
        $request->validate(['sexo' => 'required']);


        //$resultados=Persona::with('id','nombres','apellido_paternidad','apellido_maternidad', 'sexo') ->where('sexo', $request->sexo)
        $resultados = CargoLaboral::select('nombre', 'dependencia_id')
            ->orderBy('id')
            ->get(); //3=> inscrito


        return $resultados;
    }

    public function countAllValidacionesByType($formulario_validacion_tipo)
    {
        $validaciones = Validacion::select('tipo_estado', DB::raw('COUNT(*) as total'))
            ->where('formulario_validacion_tipo_id', $formulario_validacion_tipo)
            ->groupBy('tipo_estado')
            ->get();

        $count_validaciones = [];
        foreach ($validaciones as $validacion) {
            $count_validaciones[$validacion->tipo_estado] = $validacion->total;
        }
        return $count_validaciones;
    }
}
