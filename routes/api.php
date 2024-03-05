<?php
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Providers\RouteServiceProvider;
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
use App\Http\Controllers\TipoDocumentoController;
use App\Http\Controllers\IdiomaController;
use App\Http\Controllers\TipoDiscapacidadController;
use App\Http\Controllers\GradoController;
use App\Http\Controllers\InstitucionController;
use App\Http\Controllers\UbigeoController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\TipoVacunaController;
use App\Http\Controllers\TrabajadorController;
use App\Http\Controllers\DocumentosController;
use App\Http\Controllers\TipoFamiliaController;
use App\Http\Controllers\Api\TipoTrabajadorController;
use App\Http\Controllers\Api\TipoContratoController;
use App\Http\Controllers\Api\TipoDetalleController;
use App\Http\Controllers\Api\DetalleController;

use App\Http\Controllers\Api\PuestoLaboralController;
use App\Http\Controllers\Api\DetallePuestoLaboralController;

use App\Http\Controllers\Api\DependenciaController;
use App\Http\Controllers\Api\UbicacionController;
use App\Http\Controllers\Api\TipoPeriodoController;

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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return Inertia::render('Dashboard');
  })->name('dashboard');

Route::name('ubigeos.')->prefix('ubigeos')->group(function () {
    Route::get('/paises', [UbigeoController::class, 'getPaises'])->name('paises');
    Route::get('/paisesp', [UbigeoController::class, 'getPaisesP'])->name('paisesp');
    Route::get('/departamentos', [UbigeoController::class, 'getDepartamentos'])->name('departamentos');
    Route::get('/{dpto}/provincias', [UbigeoController::class, 'getProvincias'])->name('provincias');
    Route::get('/{prov}/distritos', [UbigeoController::class, 'getDistritos'])->name('distritos');
});

Route::name('docu_tipos.')->prefix('docu_tipos')->group(function () {
    Route::post('/tipo-documentos', [TipoDocumentoController::class, 'buscarDocuTipo']);
});
Route::name('docu_tipos.')->prefix('docu_tipos')->group(function () {
    Route::post('/tipo-documentos_temp/{persona}', [TipoDocumentoController::class, 'buscarDocuTipoTemp']);
});
Route::name('docu_tipos.')->prefix('docu_tipos')->group(function () {
    Route::post('/tipo-documentos_general_busqueda/{documento}', [TipoDocumentoController::class, 'buscaGeneralDocuTipo']);
});
// LLENAR EL SELECT DE TIPO DE VACUNAS
Route::name('vacu_tipos.')->prefix('vacu_tipos')->group(function () {
    Route::get('/tipo-vacunas', [TipoVacunaController::class, 'buscarVacuTipo']);
});

Route::name('idio_tipos.')->prefix('idio_tipos')->group(function () {
    Route::post('/tipo-idiomas', [IdiomaController::class, 'buscarIdioTipo']);
});

Route::name('busqueda_documentos.')->prefix('busqueda_documentos')->group(function () {
    Route::get('/numero_documento/{numero_dni}', [DocumentosController::class, 'buscarDocumentoIdentidad']);
});


Route::name('idio_tipos')->prefix('idio_tipos')->group(function () {
    Route::post('/tipo-idiomas_general_busqueda/{idioma}', [IdiomaController::class, 'buscarGeneralIdioTipo']);
});

Route::name('idio_tipos.')->prefix('idio_tipos')->group(function () {
    Route::post('/tipo-idioma_temp/{persona}', [IdiomaController::class, 'buscarIdiomaTipoTemp']);
});

Route::name('disc_tipos.')->prefix('disc_tipos')->group(function () {
    Route::post('/tipo-discapacidades', [TipoDiscapacidadController::class, 'buscarDiscTipo']);
});
Route::name('disc_tipos.')->prefix('disc_tipos')->group(function () {
    Route::post('/temp_tipo-discapacidades', [TipoDiscapacidadController::class, 'buscarDiscTipoTemp']);
});
// Route::name('grados_tipos.')->prefix('grados_tipos')->group(function () {
//     Route::post('/tipo-grados', [GradoController::class, 'buscarDiscTipo']);
// });
// Route::name('grad_tipos.')->prefix('grad_tipos')->group(function () {
//     Route::get('/tipo-grados', [GradoController::class, 'buscarGradTipo']);
// });
Route::name('grad_tipos.')->prefix('grad_tipos')->group(function () {
    Route::post('/tipo-grados', [GradoController::class, 'buscarGradTipo']);
});
Route::name('grad_tipos.')->prefix('grad_tipos')->group(function () {
    Route::post('/temp_tipo-grados', [GradoController::class, 'buscarGradTipoTemp']);

});

// Route::name('grad_tipos_academicos.')->prefix('grad_tipos_academicos')->group(function () {
//     Route::get('/tipo-grados-academicos', [GradoController::class, 'buscarGradAcademicoTipo']);
// });
Route::name('grad_tipos_academicos.')->prefix('grad_tipos_academicos')->group(function () {
    Route::post('/tipo-grados-academicos', [GradoController::class, 'buscarGradAcademicoTipo']);
});
Route::name('grad_tipos_academicos.')->prefix('grad_tipos_academicos')->group(function () {
    Route::post('/temp_tipo-grados-academicos', [GradoController::class, 'buscarGradAcademicoTipoTemp']);
    Route::post('/temp_requisitos-grados', [GradoController::class, 'buscarRequisitoGrado']);
});

Route::name('inst_tipos.')->prefix('inst_tipos')->group(function () {
    Route::get('/tipo-instituciones', [InstitucionController::class, 'buscarInstTipo']);
    Route::get('/tipo-instituciones_uni', [InstitucionController::class, 'buscarInstUniInst']);
    Route::get('/{grado_id}/{ubigeo_id}/tipo-instituciones', [InstitucionController::class, 'buscarInstTipoId'])->name('tipo-instituciones');
});

Route::name('ubig_tipos.')->prefix('ubig_tipos')->group(function () {
    Route::get('/tipo-ubigeos', [UbigeoController::class, 'buscarUbigTipo']);
});

Route::name('familiar.')->prefix('familiar')->group(function () {
    Route::get('/tipo-familia', [TipoFamiliaController::class, 'AllTipoFamiliar']);
});

Route::name('documentos.')->prefix('documentos')->group(function () {
    Route::get('/show/{id}', [PersonalController::class, 'verDocumento_DocumentoIdentidad'])->name('show');
});
Route::name('documentos_trabajador.')->prefix('documentos_trabajador')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verDocumento_DocumentoIdentidad'])->name('show');
});

Route::name('idiomas.')->prefix('idiomas')->group(function () {
    Route::get('/show/{id}', [PersonalController::class, 'verInfo_Idioma'])->name('show');
});
Route::name('idiomas_trabajador.')->prefix('idiomas_trabajador')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Idioma'])->name('show');
});
Route::name('tics_trabajador.')->prefix('tics_trabajador')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Tics'])->name('show');
});

Route::name('discapacidades.')->prefix('discapacidades')->group(function () {
    Route::get('/show/{id}', [PersonalController::class, 'verInfo_Discapacidad'])->name('show');
});
Route::name('discapacidades_trabajador.')->prefix('discapacidades_trabajador')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Discapacidad'])->name('show');
});

Route::name('estudios.')->prefix('estudios')->group(function () {
    Route::get('/show/{id}', [PersonalController::class, 'verInfo_Estudio'])->name('show');
});
// Route::group(['middleware' => ['role:Escalafon|Trabajador|Superadmin']], function () {
Route::name('estudios_trabajador.')->prefix('estudios_trabajador')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Estudio'])->name('show');
});
Route::name('grados_trabajador.')->prefix('grados_trabajador')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Grado'])->name('show');
});
Route::name('familiar_trabajador.')->prefix('familiar_trabajador')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Familiar'])->name('show');
});
Route::name('grados.')->prefix('grados')->group(function () {
    Route::get('/show/{id}', [PersonalController::class, 'verInfo_Grado'])->name('show');
});
// });
Route::name('vacunas.')->prefix('vacunas')->group(function () {
    Route::get('/show/{id}', [PersonalController::class, 'verInfo_Vacuna'])->name('show');
});
Route::name('vacunas_trabajador.')->prefix('vacunas_trabajador')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Vacuna'])->name('show');
});

Route::name('info_medica.')->prefix('info_medica')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Medica'])->name('show');
});
Route::name('info_medica_trabajador.')->prefix('info_medica_trabajador')->group(function () {
    Route::get('/show/{id}', [PersonalController::class, 'verInfo_Medica'])->name('show');
});
Route::name('cv.')->prefix('cv')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Cv'])->name('show');
});
Route::name('foto.')->prefix('foto')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Foto'])->name('show');
});
Route::name('documentos_general.')->prefix('documentos_general')->group(function () {
    Route::get('/show/{path}', [DocumentosController::class, 'verDocumento'])->name('show');
});
Route::name('pn.')->prefix('pn')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Pn'])->name('show');
});
Route::name('pm.')->prefix('pm')->group(function () {
    Route::get('/show/{id}', [PersonalController::class, 'verInfo_Pm'])->name('show');
});
Route::name('pm_trabajador.')->prefix('pm_trabajador')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Pm'])->name('show');
});
// CV DOCENTE
Route::name('cv_docente.')->prefix('cv_docente')->group(function () {
    Route::get('/show/{id}', [TrabajadorController::class, 'verInfo_Cv_Docente'])->name('show');
});
//Lista Grados
Route::name('grad_tipos_academicos.')->prefix('grad_tipos_academicos')->group(function () {
    Route::post('/tipo-grados', [GradoController::class, 'buscarGrados']);
});


Route::name('tipo_puesto_laboral.')->prefix('tipo_puesto_laboral')->group(function () {
  Route::get('/', [PuestoLaboralController::class, 'index']);
  Route::post('/', [PuestoLaboralController::class, 'store']);
});


Route::name('puesto_laboral.')->prefix('puesto_laboral')->group(function () {
  Route::post('/', [PuestoLaboralController::class, 'store']);
});

Route::name('detalle_puesto_laboral.')->prefix('detalle_puesto_laboral')->group(function () {
  Route::post('/', [DetallePuestoLaboralController::class, 'store']);
});

Route::name('tipo_trabajador.')->prefix('tipo_trabajador')->group(function () {
  Route::get('/', [TipoTrabajadorController::class, 'index']);
});

Route::name('tipo_contrato.')->prefix('tipo_contrato')->group(function () {
  Route::get('/', [TipoContratoController::class, 'index']);
  Route::get('/trabajador/{id}', [TipoContratoController::class, 'findByTipoTrabajadorId']);
});

Route::name('tipo_detalle.')->prefix('tipo_detalle')->group(function () {
  Route::get('/', [TipoDetalleController::class, 'index']);
  Route::get('/contrato/{id}', [TipoDetalleController::class, 'findByTipoContratoId']);
});

Route::name('detalle.')->prefix('detalle')->group(function () {
  Route::get('/', [DetalleController::class, 'index']);
  Route::get('/detalle/{id}', [DetalleController::class, 'findByTipoDetalleId']);
});

Route::name('ubicaciones.')->prefix('ubicaciones')->group(function () {
  Route::get('/', [UbicacionController::class, 'index']);
});

Route::name('dependencias.')->prefix('dependencias')->group(function () {
  Route::get('/', [DependenciaController::class, 'index']);
});

Route::name('tipo_periodos.')->prefix('tipo_periodos')->group(function () {
  Route::get('/', [TipoPeriodoController::class, 'index']);
});
