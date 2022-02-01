<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//use App\Http\Controllers\UbigeoController;
use App\Http\Controllers\ColegioController;
use App\Http\Controllers\EscuelaController;
use App\Http\Controllers\EspecialidadController;
use App\Http\Controllers\InstrumentoController;
use App\Http\Controllers\PostulanteController;
use App\Http\Controllers\TipoDocController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\DocuTipoController;
use App\Http\Controllers\ProcesoFaseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BancoBcpController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\UniversidadController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*Route::name('ubigeos.')->prefix('ubigeos')->group(function () {
    Route::get('/paises', [UbigeoController::class, 'getPaises'])->name('paises');
    Route::get('/departamentos', [UbigeoController::class, 'getDepartamentos'])->name('departamentos');
    Route::get('/{dpto}/provincias', [UbigeoController::class, 'getProvincias'])->name('provincias');
    Route::get('/{prov}/distritos', [UbigeoController::class, 'getDistritos'])->name('distritos');
});*/

Route::name('colegios.')->prefix('colegios')->group(function () {
    Route::get('/in/{ubigeo_id}', [ColegioController::class, 'getByUbigeo']);
    Route::get('/colegio/{cod}', [ColegioController::class, 'getByCod']);
});

Route::name('proceso_fases.')->prefix('proceso_fases')->group(function () {
    Route::get('/{year}/{proceso_id}', [ProcesoFaseController::class, 'findAllProcesoFases']);
});

Route::name('tipo_docs.')->prefix('tipo_docs')->group(function () {
    Route::get('/{tipo_doc_id}', [TipoDocController::class, 'buscarTipoDoc']);
});

Route::name('docu_tipos.')->prefix('docu_tipos')->group(function () {
    Route::get('/{docu_tipo_id}', [DocuTipoController::class, 'buscarDocuTipo']);
});

Route::name('escuelas.')->prefix('escuelas')->group(function () {
    Route::get('/pregrado', [EscuelaController::class, 'pregrado']);
    Route::get('/{nues}/{espe}/pregrado', [EscuelaController::class, 'pregradoTraslado']);
    Route::get('/{nues}/especialidades', [EspecialidadController::class, 'especialidades']);
    Route::get('/{nues_nueva}/{nues_anterior}/{espe}/especialidades-nuevo', [EspecialidadController::class, 'especialidades_nuevo']);
    Route::get('/{nues}/{ndoc}/especialidades', [EspecialidadController::class, 'especialidadesTraslados']);
    Route::get('/instrumentos', [InstrumentoController::class, 'instrumentos']);
    Route::get('/universidades', [UniversidadController::class, 'universidades']);
    Route::get('/universidades-lisenciadas', [UniversidadController::class, 'universidades_lisenciadas']);
    Route::get('/universidades-no-lisenciadas', [UniversidadController::class, 'universidades_no_lisenciadas']);
});

Route::name('inscripciones.')->prefix('inscripciones')->group(function() {
    Route::get('/{proceso_fase_id}/total-preinscritos', [InscripcionController::class, 'getTotalPreinscritos'])->name('total-preinscritos');
});

Route::name('datos.')->prefix('datos')->group(function () {
    Route::get('/consulta-registro-sisacad/{dni}', [UserController::class, 'consultaSisacad']);
    Route::get('/consulta-registro-postantiguo/{dni}', [UserController::class, 'consultaPostAntiguo']);
    Route::get('/consulta-postulante/{user_id}', [UserController::class, 'consultaPostulante']);
});

Route::name('verificar.')->prefix('verificar')->group(function () {
    Route::get('/{inscripcion}', [BancoBcpController::class, 'pagoListo']);
});


Route::name('documentos.')->prefix('documentos')->group(function () {
    Route::get('show/{inscripcion}', [FileController::class, 'show']);
});