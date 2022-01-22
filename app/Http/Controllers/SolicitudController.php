<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solicitud;
use App\Models\TipoSolicitud;
use App\Models\ProcesoFase;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use App\Notifications\SolicitudAtendida;
use App\Mail\SolicitudAtendidaExterno;
use Illuminate\Support\Facades\Log;

class SolicitudController extends Controller
{
    public function create()
    {
        $solicitud = null;
        $tipo_solicitudes = TipoSolicitud::where('estado', true)->select('id', 'nombre', 'descripcion')->get();
        return Inertia::render('Postulante/NuevaSolicitud', compact('solicitud', 'tipo_solicitudes'));
    }

    public function presentar(Request $request)
    {
        $input = $request->validate([
            'tipo_solicitud_id' => 'required',
            'detalle' => 'required',
        ]);

        $solicitud = new Solicitud;
        $solicitud->user_id = auth()->user()->id;
        $solicitud->firstname = auth()->user()->firstname;
        $solicitud->fathername = auth()->user()->fathername;
        $solicitud->mothername = auth()->user()->mothername;
        $solicitud->email = auth()->user()->email;
        $solicitud->dni = auth()->user()->ndoc;
        $solicitud->tipo_solicitud_id = $request->tipo_solicitud_id;
        $solicitud->detalle = $request->detalle;
        $solicitud->estado = false;

        if(auth()->user()->postulante){
            $solicitud->telefono = auth()->user()->postulante->telefono;
            $solicitud->telefono_emergencia = auth()->user()->postulante->telefono_emergencia;
        }

        if ($solicitud->save()) {
            $msg = 'Se presentó su solicitud exitosamente.';
            $status = true;
        } else {
            $msg = 'Ocurrió un problema al enviar su solicitud.';
            $status = false;
        }
        return response()->json(['mensaje' => $msg, 'status' => $status]);
    }

    public function getSolicitudes(Request $request)
    {
        if (!$request->has('page')) {
            return Inertia::render('Admin/Solicitudes/Listar');
        }

        $query = Solicitud::join('tipo_solicitudes', 'tipo_solicitudes.id', '=', 'solicitudes.tipo_solicitud_id')
            ->select(DB::raw("CONCAT(solicitudes.firstname, ' ', solicitudes.fathername, ' ', solicitudes.mothername) AS name"), 
                'solicitudes.*', DB::raw("TO_CHAR(solicitudes.created_at,'DD-MM-YYYY') AS fecha"), 'tipo_solicitudes.nombre')
            ->where('solicitudes.estado', false)
            ->where('solicitudes.firstname', 'like', '%' . $request->filter . '%')
            ->orderBy('solicitudes.created_at', 'asc');

        $sortby = $request->sortby;

        if ($sortby && !empty($sortby)) {
            $sortdirection = $request->sortdesc == "true" ? 'desc' : 'asc';
            $query = $query->orderBy($sortby, $sortdirection);
        }
        
        return $query->paginate($request->size);
    }

    public function solicitudAtencion(Request $request, Solicitud $solicitud)
    {
        $input = $request->validate([
            'respuesta' => 'required',
        ]);
        
        try {
            $solicitud->respuesta = $request->respuesta;
            $solicitud->estado = true;
            $solicitud->operador_id = auth()->user()->id;
            $user_postulante = User::find($solicitud->user_id);
            $tipo_sol = TipoSolicitud::find($solicitud->tipo_solicitud_id);
            if($user_postulante){
                $user_postulante->notify(new SolicitudAtendida($tipo_sol->nombre, $solicitud->respuesta));
            } else {
                \Mail::to($solicitud->email)->send(new SolicitudAtendidaExterno($solicitud->respuesta));
            }
            $solicitud->update();
            $result = ['successMessage' => 'Solicitud atendida con éxito'];
        }
        catch(\Exception $e) {
            $result = ['errorMessage' => 'No se pudo atender la solicitud, ocurrió un error'];
            \Log::warning('SolicitudController@restore, Detalle: "'.$e->getMessage().'" on file '.$e->getFile().':'.$e->getLine());           
        }
        return redirect()->route('operador.solicitudes')->with($result);
    }

    public function consultarSolicitudes()
    {
        $solicitud = Solicitud::where('email', auth()->user()->email)->where('estado', false)->first();
        if($solicitud){
            return ['solicitud' => true];
        }
        return ['solicitud' => false];
    }

    public function consultarSolicitudesCorreo($correo)
    {
        $solicitud = Solicitud::where('email', $correo)->where('estado', false)->first();
        if($solicitud){
            return true;
        }
        return false;
    }

    public function formulario_contacto()
    {
        $solicitud = null;
        $tipo_solicitudes = TipoSolicitud::where('estado', true)->select('id', 'nombre', 'descripcion')->get();
        return Inertia::render('Postulante/NuevaSolicitudExterna', compact('solicitud', 'tipo_solicitudes'));
    }

    public function presentar_externo(Request $request)
    {
        $input = $request->validate([
            'nombre' => 'required',
            'appaterno' => 'required',
            'apmaterno' => 'required',
            'correo' => 'required',
            'ndoc' => 'required',
            'telefono' => 'required',
            'tipo_solicitud_id' => 'required',
            'detalle' => 'required',
        ]);

        $ha_presentado = $this->consultarSolicitudesCorreo($request->correo);

        if(!$ha_presentado){
            $solicitud = new Solicitud;
            $solicitud->firstname = $request->nombre;
            $solicitud->fathername = $request->appaterno;
            $solicitud->mothername = $request->apmaterno;
            $solicitud->email = $request->correo;
            $solicitud->dni = $request->ndoc;
            $solicitud->tipo_solicitud_id = $request->tipo_solicitud_id;
            $solicitud->telefono = $request->telefono;
            $solicitud->tipo_solicitud_id = $request->tipo_solicitud_id;
            $solicitud->detalle = $request->detalle;
            $solicitud->estado = false;
            $solicitud->save();
            $msg = 'Se presentó su solicitud exitosamente.';
            $status = true;
        } else {
            $msg = 'Usted ya registra una solicitud presentada, este pendiente a su correo 
            electrónico para ver el resultado de su solicitud.';
            $status = false;
        }
        return response()->json(['mensaje' => $msg, 'status' => $status]);
    }
}
