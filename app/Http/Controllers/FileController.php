<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\VerifyImageService;
use App\Models\Document;
use App\Models\Archivo;
use App\Models\Inscripcion;
use App\Models\Postulante;
use App\Models\User;

class FileController extends Controller
{
    protected $verify_img_service;

    public function __construct(VerifyImageService $verify_img_service)
    {
        $this->verify_img_service = $verify_img_service;
    }

    /**
     * Guarda una foto del postulante, en formato jpeg.
     */
    public function uploadPhoto(Request $request)
    {
        $this->validate($request, [
            'foto' => 'required|file|mimes:jpeg,jpg|max:1024',
            'proceso_fase_id' => 'required|int'
        ]);

        if($request->hasfile('foto')){
            $file = $request->file('foto');
            $temp_path = $file->getPathName();
            
            // Validar foto
            $validate_foto_result = $this->verify_img_service->getErrors($temp_path/*, $filename*/);
            if(!$validate_foto_result['ok']){
                return response()->json(['errors' => ['foto' => $validate_foto_result['errors']]], 422);
            }

            $name = auth()->user()->ndoc.'.jpg';
            $year = now()->year;
            $path = $year.'/'.$request->proceso_fase_id.'/'.auth()->user()->id.'/fotos';
            $file->move(\Storage::path($path), $name);

            $archivo= new Archivo();
            $archivo->ext = 'jpg';
            $archivo->mime = 'image/jpg';
            $archivo->path = $path .'/' . $name;
            $archivo->unlinked = true;
            $archivo->uploaded_at = now();
            $archivo->user_id = auth()->user()->id;
            $archivo->save();
        } else {
            return response()->json(['errors' => 'No has subido el archivo correctamente'], 500);
        }

        return response()->json(['errors' => null, 'file_id' => $archivo->id]);
    }

    /**
     * Guarda un documento del postulante en formato pdf.
     */
    public function uploadDocument(Request $request)
    {
        $this->validate($request, [
            'documento' => 'required|file|mimes:pdf|max:2048',
            'proceso_fase_id' => 'required|int' // validar que este en la db
        ]);

        if($request->hasfile('documento')){
            $file = $request->file('documento');
            $name = time().'.pdf';
            $year = now()->year;
            $path = $year.'/'.$request->proceso_fase_id.'/'.auth()->user()->id.'/files';
            $file->move(\Storage::path($path), $name);

            $archivo= new Archivo();
            $archivo->ext = 'pdf';
            $archivo->mime = 'application/pdf';
            $archivo->path = $path.'/'.$name;
            $archivo->unlinked = true;
            $archivo->uploaded_at = now();
            $archivo->user_id = auth()->user()->id;
            $archivo->save();
        } else {
            return response()->json(['errors' => 'No has subido el archivo correctamente'], 500);
        }

        return response()->json(['errors' => null, 'file_id' => $archivo->id]);
    }

    public function loadDocument($archivo_id)
    {
        // Validar que sea un operador asignado
        $archivo = Archivo::findOrFail($archivo_id);
        
        return response()->file(\Storage::path($archivo->path));
        //return response()->json(['archivo' => $archivo]);
    }

    /**
     * Guarda una foto del postulante, subido como admin, en formato jpeg.
     */
    public function uploadPhotoAdmin(Request $request)
    {
        $this->validate($request, [
            'foto' => 'required|file|mimes:jpeg,jpg|max:1024',
            'user_id' => 'required|int',
            'proceso_fase_id' => 'required|int',
        ]);
        $user = User::find($request->user_id);

        if($request->hasfile('foto')){
            $file = $request->file('foto');
            $temp_path = $file->getPathName();
            
            // Validar foto
            $validate_foto_result = $this->verify_img_service->getErrors($temp_path/*, $filename*/);
            if(!$validate_foto_result['ok']){
                return response()->json(['errors' => ['foto' => $validate_foto_result['errors']]], 422);
            }
            
            $name = $user->ndoc.'.jpg';
            $year = now()->year;
            $path = $year.'/'.$request->proceso_fase_id.'/'.$request->user_id.'/fotos';
            $file->move(storage_path('app/public').'/'.$path, $name);

            $archivo= new Archivo();
            $archivo->ext = 'jpg';
            $archivo->mime = 'image/jpg';
            $archivo->path = $path.'/'.$name;
            $archivo->unlinked = true;
            $archivo->uploaded_at = now();
            $archivo->user_id = $request->user_id;
            $archivo->save();
        } else {
            return response()->json(['errors' => 'No has subido el archivo correctamente'], 500);
        }

        return response()->json(['errors' => null, 'file_id' => $archivo->id]);
    }

    /**
     * Guarda un documento del postulante en formato pdf, como administrador.
     */
    public function uploadDocumentAdmin(Request $request)
    {
        $this->validate($request, [
            'documento' => 'required|file|mimes:pdf|max:2048',
            'user_id' => 'required|int',
            'proceso_fase_id' => 'required|int',
        ]);

        if($request->hasfile('documento')){
            $file = $request->file('documento');
            $name = time().'.pdf';
            $year = now()->year;
            $path = $year.'/'.$request->proceso_fase_id.'/'.$request->user_id.'/files';
            $file->move(storage_path('app/public').'/'.$path, $name);

            $archivo= new Archivo();
            $archivo->ext = 'pdf';
            $archivo->mime = 'application/pdf';
            $archivo->path = $path.'/'.$name;
            $archivo->unlinked = true;
            $archivo->uploaded_at = now();
            $archivo->user_id = $request->user_id;
            $archivo->save();
        } else {
            return response()->json(['errors' => 'No has subido el archivo correctamente'], 500);
        }

        return response()->json(['errors' => null, 'file_id' => $archivo->id]);
    }
}
