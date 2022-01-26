<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
// use App\Http\Controllers\UbigeoController;// 
// use App\Http\Controllers\AdmisionEscuelaController;
// use App\Http\Controllers\ProcesoFaseController;
// use App\Http\Controllers\PreInscripcionController;
// use App\Http\Controllers\PostulanteController;
// use App\Http\Controllers\TipoDocController;
// use App\Http\Controllers\FileController;
// use App\Http\Controllers\InscripcionController;
// use App\Http\Controllers\AdminController;
// use App\Http\Controllers\OperadorController;
// use App\Http\Controllers\DocuTipoController;
// use App\Http\Controllers\ProcesoController;
// use App\Http\Controllers\FaseController;
// use App\Http\Controllers\EscuelaController;
// use App\Http\Controllers\EspecialidadController;
// use App\Http\Controllers\InstrumentoController;
// use App\Http\Controllers\ColegioController;
// use App\Http\Controllers\TipoExtraordinarioController;
// use App\Http\Controllers\DocumentacionProcesoController;
use App\Http\Controllers\LoginWithGoogleController;
use App\Http\Controllers\LegajoController;
use App\Http\Controllers\UnavaibleController;
use App\Http\Controllers\LinkController;
// use App\Http\Controllers\ConceptoMontoController;
// use App\Http\Controllers\CorrecionController;
// use App\Http\Controllers\AtencionController;
// use App\Http\Controllers\ReporteController;
// use App\Http\Controllers\TurnoController;
// use App\Http\Controllers\VerifyEmailController;
// use App\Http\Controllers\SedeController;
// use App\Http\Controllers\AreaController;
// use App\Http\Controllers\PabellonController;
// use App\Http\Controllers\ProcesoFaseAulaController;
// use App\Http\Controllers\AulaController;
// use App\Http\Controllers\EmailController;
// use App\Http\Controllers\UsuarioController;
// use App\Http\Controllers\RolController;
// use App\Http\Controllers\ValidacionController;
// use App\Http\Controllers\DescuentoController;
// use App\Http\Controllers\SolicitudController;
// use App\Http\Controllers\TipoSolicitudController;
// use App\Http\Controllers\SupervisionController;
// use App\Http\Controllers\UniversidadController;
// use App\Http\Controllers\ProcesoEscuelaController;
// use App\Http\Controllers\ImportExcelController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Auth/LoginAdmin', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/acceso-admin', function () {
    return Inertia::render('Auth/LoginAdmin');
})->name('admin.login');

Route::name('admin.')->prefix('admin')->middleware('admin')->group(function () {
    Route::get('/dashboard', [LinkController::class, 'showDashboard'])->withoutMiddleware(['admin'])->name('dashboard');
});

Route::name('escalafon.')->prefix('escalafon')->middleware('escalafon')->group(function () {
    Route::get('/escalafon/legajos', [LegajoController::class, 'show'])->withoutMiddleware(['escalafon'])->name('legajos');
    // Route::get('/escalafon/unavailable', [UnavaibleController::class, 'show1'])->withoutMiddleware(['escalafon'])->name('pensiones');
    // Route::get('/escalafon/unavailable', [UnavaibleController::class, 'show2'])->withoutMiddleware(['escalafon'])->name('planillas');
    // Route::get('/escalafon/unavailable', [UnavaibleController::class, 'show3'])->withoutMiddleware(['escalafon'])->name('conserjeria');
    // Route::get('/escalafon/unavailable', [UnavaibleController::class, 'show4'])->withoutMiddleware(['escalafon'])->name('pad');
    // Route::get('/escalafon/unavailable', [UnavaibleController::class, 'show5'])->withoutMiddleware(['escalafon'])->name('capacitaciones');
    // Route::get('/escalafon/unavailable', [UnavaibleController::class, 'show6'])->withoutMiddleware(['escalafon'])->name('control');
});


// Route::name('escalafon.')->prefix('escalafon')->group(function () {

//     Route::get('/legajo/show', [LegajoController::class, 'show'])->name('show');

// });

// Route::middleware(['auth:sanctum', 'verified'])->get('/fases', function () {
//     return Inertia::render('Fases');
// })->name('fases');

// Route::middleware(['auth:sanctum', 'verified'])->get('/observacion', function () {
//     return Inertia::render('Observacion');
// })->name('observacion');

// Route::get('validar/exoneracion_por_dni', [ValidacionController::class, 'exoneracion_por_dni'])->name('validar.exoneracion_por_dni');
// Route::get('validar/escuelas_por_dni', [ValidacionController::class, 'escuelas_por_dni'])->name('validar.escuelas_por_dni');
// Route::get('validar/escuelas_por_apn_fecha_nac', [ValidacionController::class, 'escuelas_por_apn_fecha_nac'])->name('validar.escuelas_por_apn_fecha_nac');
// Route::get('validar/escuelas_por_codigo_especialidad', [ValidacionController::class, 'escuelas_por_codigo_especialidad'])->name('validar.escuelas_por_codigo_especialidad');
// Route::get('validar/ingresantes_por_proceso', [ValidacionController::class, 'ingresantes_por_proceso'])->name('validar.ingresantes_por_proceso');

// Route::middleware(['auth:sanctum', 'verified'])->group(function () {
//     Route::get('dirigir', [PostulanteController::class, 'dirigir']);
//     Route::get('modalidades', [ProcesoFaseController::class, 'list'])->middleware('postulante')->name('modalidades');

//     Route::name('preinscripciones.')->prefix('preinscripciones')->middleware('postulante')->group(function () {
//         Route::get('completar_datos', [PreInscripcionController::class, 'completarDatos'])->name('completar_datos')->withoutMiddleware('postulante');
//         Route::get('confirmar_datos/{proceso_fase_id}/{tipo_extraordinario_id?}', [PreInscripcionController::class, 'confirmarDatos'])->name('confirmar_datos');
//         Route::post('/dirigir', [PreInscripcionController::class, 'dirigir'])->name('dirigir');
//         Route::get('formulario/{proceso_fase_id}/{tipo_extraordinario_id?}', [PreInscripcionController::class, 'getFormulario'])->name('formulario');
//         Route::post('preinscribir', [PreInscripcionController::class, 'preinscribir'])->name('preinscribir');
//         //Route::post('preinscribir', [PreInscripcionController::class, 'preinscribir_cepreunsa'])->name('preinscribir');
//         Route::post('actualizar', [PreInscripcionController::class, 'actualizar'])->name('actualizar');

//         Route::get('/seguimiento', [InscripcionController::class, 'index'])->name('seguimiento.index');
//         Route::get('/seguimiento_ver/{inscripcion_id}', [InscripcionController::class, 'seguimiento'])->name('seguimiento.mostrar');
//         Route::get('/generarpdf/{inscripcion}', [InscripcionController::class, 'generarpdf'])->name('generarpdf');
//         Route::get('/generarpdffinal/{inscripcion}', [InscripcionController::class, 'generarpdfFinal'])->name('generarpdffinal');
//         Route::get('/generarpdfcarnet/{inscripcion}', [InscripcionController::class, 'generarPDFCarnet'])->name('generarpdfcarnet');
//         Route::get('/generarpdfcarnettest/{inscripcion}', [InscripcionController::class, 'generarPDFCarnet'])->name('generarpdfcarnettest')->withoutMiddleware('postulante');
//         Route::post('/matricula', [InscripcionController::class, 'seleccionarGrupo'])->name('matricula');

//         Route::get('/observaciones', [InscripcionController::class, 'observaciones'])->name('seguimiento.observaciones');
//     });

//     Route::name('postulantes.')->prefix('postulantes')->group(function () {
//         Route::post('create', [PostulanteController::class, 'store'])->name('create');
//         Route::post('confirmar/{postulante}', [PostulanteController::class, 'confirmar'])->name('confirmar');
//         Route::post('/{postulante}/update', [PostulanteController::class, 'update'])->name('update');
//         Route::get('/solicitud', [SolicitudController::class, 'create'])->name('solicitud');
//         Route::post('/presentar', [SolicitudController::class, 'presentar'])->name('presentar');
//         Route::get('/consultar', [SolicitudController::class, 'consultarSolicitudes'])->name('consultar');
//     });

//     Route::name('files.')->prefix('files')->middleware('postulante')->group(function () {
//         Route::post('upload-photo', [FileController::class, 'uploadPhoto'])->name('upload_photo');
//         Route::post('upload-document', [FileController::class, 'uploadDocument'])->name('upload_document');
//         Route::get('load/{archivo_id}', [FileController::class, 'loadDocument'])->withoutMiddleware(['postulante'])->middleware('admin')->name('load');
//     });

    
    // Route::name('admin.')->prefix('admin')->middleware('admin')->group(function () {
    //     Route::get('/dashboard/{proceso_fase_id}', [ReporteController::class, 'showDashboard'])->withoutMiddleware(['admin'])->name('dashboard');
    //     Route::get('/dashboard', [ReporteController::class, 'showDashboard'])->withoutMiddleware(['admin'])->name('dashboard');
    //     Route::get('/repartir', [AdminController::class, 'repartirValidacionesOperadores'])->name('repartir');
    //     Route::get('/correciones/correcionfotos', [CorrecionController::class, 'index'])->name('correcionfotos.index');

    //     Route::post('/operadores/{operador}/restaurar', [OperadorController::class, 'restore'])->name('operadores.restore');
    //     Route::resource('operadores', OperadorController::class)->parameters([
    //         'operadores' => 'operador'
    //     ]);

    //     Route::post('/colegios/{colegio}/restaurar', [ColegioController::class, 'restore'])->name('colegios.restore');
    //     Route::resource('colegios', ColegioController::class);

    //     Route::post('/universidades/{universidad}/restaurar', [UniversidadController::class, 'restore'])->name('universidades.restore');
    //     Route::resource('universidades', UniversidadController::class)->parameters([
    //         'universidades' => 'universidad'
    //     ]);

    //     Route::resource('escuelas', EscuelaController::class)->parameters([
    //         'escuelas' => 'escuela'
    //     ]);

    //     Route::resource('especialidades', EspecialidadController::class)->parameters([
    //         'especialidades' => 'especialidad'
    //     ]);

    //     Route::resource('instrumentos', InstrumentoController::class)->parameters([
    //         'instrumentos' => 'instrumento'
    //     ]);

    //     Route::post('/usuarios/{usuario}/restaurar', [UsuarioController::class, 'restore'])->name('usuarios.restore');
    //     Route::resource('usuarios', UsuarioController::class);

    //     Route::post('/roles/{rol}/restaurar', [RolController::class, 'restore'])->name('roles.restore');
    //     Route::resource('roles', RolController::class);

    //     Route::post('/tipo_docs/{tipo_doc}/restaurar', [TipoDocController::class, 'restore'])->name('tipo_docs.restore');
    //     Route::resource('tipo_docs', TipoDocController::class);

    //     Route::post('/procesos/{proceso}/restaurar', [ProcesoController::class, 'restore'])->name('procesos.restore');
    //     Route::resource('procesos', ProcesoController::class);

    //     Route::post('/fases/{fase}/restaurar', [FaseController::class, 'restore'])->name('fases.restore');
    //     Route::resource('fases', FaseController::class);

    //     Route::post('/tipo_extraordinarios/{tipo_extraordinario}/restaurar', [TipoExtraordinarioController::class, 'restore'])->name('tipo_extraordinarios.restore');
    //     Route::resource('tipo_extraordinarios', TipoExtraordinarioController::class);

    //     Route::post('/documentacion_procesos/{documentacion_proceso}/restaurar', [DocumentacionProcesoController::class, 'restore'])->name('documentacion_procesos.restore');
    //     Route::resource('documentacion_procesos', DocumentacionProcesoController::class);
                
    //     Route::resource('admision_escuelas', AdmisionEscuelaController::class);
    //     Route::post('/admision_escuelas/{admision_escuela}/activar', [AdmisionEscuelaController::class, 'activar'])->name('admision_escuelas.activar');
    //     Route::post('/admision_escuelas/{admision_escuela}/desactivar', [AdmisionEscuelaController::class, 'desactivar'])->name('admision_escuelas.desactivar');

    //     Route::post('/proceso_fases/{proceso_fase}/restaurar', [ProcesoFaseController::class, 'restore'])->name('proceso_fases.restore');
    //     Route::resource('proceso_fases', ProcesoFaseController::class);

    //     Route::post('/proceso_fase_aulas/{proceso_fase_aula}/restaurar', [ProcesoFaseAulaController::class, 'restore'])->name('proceso_fase_aulas.restore');
    //     Route::resource('proceso_fase_aulas', ProcesoFaseAulaController::class);

    //     Route::post('/conceptos/{concepto}/restaurar', [ConceptoController::class, 'restore'])->name('conceptos.restore');
    //     Route::resource('conceptos', ConceptoController::class);

    //     Route::post('/concepto_montos/{concepto_monto}/restaurar', [ConceptoMontoController::class, 'restore'])->name('concepto_montos.restore');
    //     Route::resource('concepto_montos', ConceptoMontoController::class);

    //     Route::post('/docu_tipos/{docu_tipo}/restaurar', [DocuTipoController::class, 'restore'])->name('docu_tipos.restore');
    //     Route::resource('docu_tipos', DocuTipoController::class);

    //     Route::post('/turnos/{turno}/restaurar', [TurnoController::class, 'restore'])->name('turnos.restore');
    //     Route::resource('turnos', TurnoController::class);
    //     Route::post('/cambiar_turno', [TurnoController::class, 'cambiarTurno'])->name('cambiar_turno');

    //     Route::post('/areas/{area}/restaurar', [AreaController::class, 'restore'])->name('areas.restore');
    //     Route::resource('areas', AreaController::class);

    //     Route::post('/sedes/{sede}/restaurar', [SedeController::class, 'restore'])->name('sedes.restore');
    //     Route::resource('sedes', SedeController::class);

    //     Route::post('/pabellones/{pabellon}/restaurar', [PabellonController::class, 'restore'])->name('pabellones.restore');
    //     Route::resource('pabellones', PabellonController::class)->parameters([
    //         'pabellones' => 'pabellon'
    //     ]);

    //     Route::post('/aulas/{aula}/restaurar', [AulaController::class, 'restore'])->name('aulas.restore');
    //     Route::resource('aulas', AulaController::class);

    //     Route::post('/procesofaseaulas/{procesofaseaula}/restaurar', [ProcesoFaseAulaController::class, 'restore'])->name('procesofaseaulas.restore');
    //     Route::resource('procesofaseaulas', ProcesoFaseAulaController::class);

    //     Route::get('proceso_escuelas/{proceso}/{tipo_extraordinario?}', [ProcesoEscuelaController::class, 'list'])->name('proceso_escuelas.listar');
    //     Route::post('/proceso_escuelas/bring', [ProcesoEscuelaController::class, 'bring'])->name('proceso_escuelas.bring');
    //     Route::post('/proceso_escuelas/change_status', [ProcesoEscuelaController::class, 'changeStatus'])->name('proceso_escuelas.change_status');
    //     Route::delete('/proceso_escuelas/{proceso_id}/{admision_escuela_id}/{tipo_extraordinario_id?}', [ProcesoEscuelaController::class, 'remove'])->name('proceso_escuelas.destroy');

    //     //Route::post('/ubigeos/{ubigeo}/restaurar', [UbigeoController::class, 'restore'])->name('ubigeos.restore');
    //     Route::resource('ubigeos', UbigeoController::class);
    //     Route::get('/ubigeos_create_parents', [UbigeoController::class, 'create_parents'])->name('ubigeos.create_parents');

    //     Route::post('/tipo_solicitudes/{tipo_solicitud}/restaurar', [TipoSolicitudController::class, 'restore'])->name('tipo_solicitudes.restore');
    //     Route::resource('tipo_solicitudes', TipoSolicitudController::class)->parameters([
    //         'tipo_solicitudes' => 'tipo_solicitud'
    //     ]);
    // });

    // Route::name('operador.')->prefix('operador')->middleware('operador')->group(function () {
    //     Route::get('/index', [InscripcionController::class, 'mostrarTableroOperador'])->name('index');
    //     Route::get('/tablero', [InscripcionController::class, 'mostrarTableroOperador'])->name('tablero');
    //     Route::get('/revisar/{atencion}', [AtencionController::class, 'revisarInscripcion'])->name('revisar');
    //     Route::get('/bandeja', [OperadorController::class, 'getBandejaItems'])->name('bandeja');
    //     Route::get('/distribucion', [OperadorController::class, 'getDistribucionAtenciones'])->name('distribucion_atenciones');
    //     Route::get('/personal-asignado/{proceso_fase_id}', [OperadorController::class, 'getPersonalAsignado'])->name('get_personal_asignado');
    //     Route::get('/count_atenciones_operador', [OperadorController::class, 'countAtencionesOperador'])->name('count_atenciones_operador');
    //     Route::post('/asignar-personal', [OperadorController::class, 'asignarPersonalAtencion'])->name('asignar_personal_proceso');
    //     Route::post('/reasignar-atenciones', [OperadorController::class, 'reasignarAtenciones'])->name('reasignar_atenciones');
    //     Route::post('/editar', [PostulanteController::class, 'editarDatos'])->name('editar');

    //     Route::get('/subir-archivos/{atencion}', [InscripcionController::class, 'subirArchivos'])->name('subir_archivos');
    //     Route::post('upload-photo-admin', [FileController::class, 'uploadPhotoAdmin'])->name('upload_photo_admin');
    //     Route::post('upload-document-admin', [FileController::class, 'uploadDocumentAdmin'])->name('upload_document_admin');
    //     Route::post('actualizar-admin', [PreInscripcionController::class, 'actualizarAdmin'])->name('actualizar_admin');

    //     Route::get('/validaciones', [AtencionController::class, 'index'])->name('validaciones');
    //     Route::get('/asignaciones', [AtencionController::class, 'getOperadorAsignaciones'])->name('asignaciones');
    //     Route::get('/asignaciones_observadas', [AtencionController::class, 'getAsignacionesObservadas'])->name('asignaciones.observadas');
    //     Route::post('/update_inscripcion/{atencion}', [AtencionController::class, 'update_inscripcion'])->name('asignaciones.update_data');

    //     Route::get('confirmar-preinscripcion/{atencion}', [AtencionController::class, 'confirmPreInscription'])->name('confirmar_preinscripcion');
    //     Route::put('observar-preinscripcion/{atencion}', [AtencionController::class, 'observePreInscription'])->name('observar_preinscripcion');
    //     Route::post('derivar/{atencion}', [AtencionController::class, 'derivarAtencion'])->name('derivar');
    //     Route::post('rechazar/{atencion}', [AtencionController::class, 'rejectPreInscription'])->name('rechazar');

    //     Route::get('/solicitudes', [SolicitudController::class, 'getSolicitudes'])->name('solicitudes');
    //     Route::post('atender_solicitud/{solicitud}', [SolicitudController::class, 'solicitudAtencion'])->name('atender_solicitud');
    //     Route::post('respuesta_automatica/{solicitud}', [SolicitudController::class, 'respuestaAutomatica'])->name('respuesta_automatica');

        // Route::name('descuentos.')->prefix('descuentos')->group(function () {
        //     Route::get('/show', [OperadorController::class, 'showDescuentos'])->name('show');
        //     Route::post('/search_postulante', [DescuentoController::class, 'searchPostulante'])->name('search_postulante');
        //     Route::get('mostrar_recibo/{inscripcion}', [DescuentoController::class, 'mostrarRecibo'])->name('mostrar_recibo');
        //     Route::get('mostrar_recibo_reintegro/{inscripcion}', [DescuentoController::class, 'mostrarReciboReintegro'])->name('mostrar_recibo_reintegro');
        //     Route::get('mostrar_retiro/{inscripcion}', [DescuentoController::class, 'mostrarRetiro'])->name('mostrar_retiro');
        //     Route::post('aplicar', [DescuentoController::class, 'aplicarDescuentos'])->name('aplicar');
        //     Route::post('aplicar_reintegro', [DescuentoController::class, 'aplicarReintegros'])->name('aplicar_reintegro');
        //     Route::post('aplicar_retiro', [DescuentoController::class, 'aplicarRetiros'])->name('aplicar_retiro');
        // });

    //     Route::name('reportes.')->prefix('reportes')->group(function () {
    //         Route::get('viewbusqueda', [ReporteController::class, 'getReporteViewBusqueda'])->name('viewbusqueda');
    //         Route::get('viewatendidos', [ReporteController::class, 'getReporteViewAtendidos'])->name('viewatendidos');
    //         Route::get('viewpreinscritos', [ReporteController::class, 'getReporteViewPreInscritos'])->name('viewpreinscritos');
    //         Route::get('viewinscritos', [ReporteController::class, 'getReporteViewInscritos'])->name('viewinscritos');
    //         Route::get('viewingresantes', [ReporteController::class, 'getReporteViewIngresantes'])->name('viewingresantes');
    //         Route::get('viewgenerales', [ReporteController::class, 'getReporteViewGenerales'])->name('viewgenerales');
    //         Route::get('viewregistrados', [ReporteController::class, 'getReporteViewRegistrados'])->name('viewregistrados');
    //         Route::get('viewpostulantes', [ReporteController::class, 'getReporteViewPostulantes'])->name('viewpostulantes');
            
    //         Route::get('viewdetalles', [ReporteController::class, 'getReporteViewDetalles'])->name('viewdetalles');
    //         ///////////////////////////// reoprtes exel//////////////////////////
    //         Route::post('inscritos', [ReporteController::class, 'getReporteInscritos'])->name('inscritos');
    //         Route::post('preinscritos', [ReporteController::class, 'getReportePreinscritos'])->name('preinscritos');
    //         // Route::post('preinscritos', [ReporteController::class, 'getReportePreinscritos'])->name('preinscritos');
    //         // Route::post('preinscritos', [ReporteController::class, 'getReportePreinscritos'])->name('preinscritos');
    //         Route::post('inscritos-suficiencia', [ReporteController::class, 'getReporteInscritosSuficiencia'])->name('inscritos-suficiencia');
    //         Route::post('preinscritos-suficiencia', [ReporteController::class, 'getReportePreinscritosSuficiencia'])->name('preinscritos-suficiencia');
    //         Route::post('aceptado-no-pagado-suficiencia', [ReporteController::class, 'getReporteAceptadoNoPagadoficiencia'])->name('aceptado-no-pagado-suficiencia');
    //         Route::post('asignacion-correos', [ReporteController::class, 'getReporteAsignacionCorreos'])->name('asignacion-correos');
    //         Route::get('revisar/{atencion}', [ReporteController::class, 'revisarReporte'])->name('revisar');
    //         //Route::post('update_correo/{atencion}', [ReporteController::class, 'update_correo'])->name('update_correo');
    //         // Route::post('update_colegio/{atencion}', [ReporteController::class, 'update_colegio'])->name('update_colegio');
    //         // Route::post('eliminar_incripcion/{inscripcion}', [ReporteController::class, 'eliminar_incripcion'])->name('eliminar_incripcion');
    //         // Route::post('eliminacion_total/{inscripcion}', [ReporteController::class, 'eliminacion_total'])->name('eliminacion_total');
    //         //Route::post('eliminar_registrado/{user}', [ReporteController::class, 'eliminar_registrado'])->name('eliminar_registrado');
    //         //Route::post('eliminar_postulante/{user}', [ReporteController::class, 'eliminar_postulante'])->name('eliminar_postulante');

    //         Route::get('inscritos-ceprunsa/{proceso_fase}', [ReporteController::class, 'getReporteInscritosCeprunsa'])->name('inscritos-ceprunsa');
    //         Route::get('inscritos-ceprunsa-general/{proceso_fase}', [ReporteController::class, 'getReporteInscritosCeprunsaGeneral'])->name('inscritos-ceprunsa-general');
    //         Route::get('correos-ceprunsa/{proceso_fase}', [ReporteController::class, 'getReporteAsignacionCorreos'])->name('correos-ceprunsa');
    //         Route::get('ingresantes/{proceso_fase}', [ReporteController::class, 'getReporteIngresantes'])->name('ingresantes');
    //     });
    // });

//     Route::name('supervision.')->prefix('supervision')->group(function () {
//         Route::get('busqueda-general',[SupervisionController::class,'getViewBusqueda'])->name('busquedageneral');
//         Route::get('busqueda/search',[SupervisionController::class,'search'])->name('busqueda.search');
//         Route::get('revisar/{inscripcion}', [SupervisionController::class, 'revisar'])->name('revisar');
//         Route::get('historial/{inscripcion}', [SupervisionController::class, 'historial'])->name('historial');
//         Route::get('detalle/{inscripcion}', [SupervisionController::class, 'detalle'])->name('detalle');
//         Route::post('eliminar_registrado/{user}', [SupervisionController::class, 'eliminar_registrado'])->name('eliminar_registrado');
//         Route::post('eliminar_postulante/{user}', [SupervisionController::class, 'eliminar_postulante'])->name('eliminar_postulante');
//         Route::post('update_correo/{atencion}', [SupervisionController::class, 'update_correo'])->name('update_correo');
//         Route::post('update_colegio/{atencion}', [SupervisionController::class, 'update_colegio'])->name('update_colegio');//ordinario
//         //Route::post('update_colegio/{atencion}', [SupervisionController::class, 'update_colegio_cepreunsa'])->name('update_colegio');//cepreunsa
//         Route::post('update_programa/{inscripcion}', [SupervisionController::class, 'update_programa_estudios'])->name('update_programa');//cepreunsa
//         Route::post('eliminar_incripcion/{inscripcion}', [SupervisionController::class, 'eliminar_incripcion'])->name('eliminar_incripcion');
//         Route::post('eliminacion_total/{inscripcion}', [SupervisionController::class, 'eliminacion_total'])->name('eliminacion_total');
//         Route::get('mostrar_recibo_supervision/{inscripcion}', [SupervisionController::class, 'mostrarReciboSupervision'])->name('mostrar_recibo_supervision');

//         Route::get('revisar_usuario_postulante/{user}', [SupervisionController::class, 'show_usuario_postulante'])->name('revisar_usuario_postulante');
//         Route::post('revisar_usuario_postulante/{user}/update', [SupervisionController::class, 'update_usuario_postulante'])->name('update_usuario_postulante');
//         Route::post('cambio_carrera/{inscripcion}', [SupervisionController::class, 'showCambioCarreraForm'])->name('cambio_carrera_form');
//         Route::post('establecer_cambio_programa/{inscripcion}', [SupervisionController::class, 'establecerCambioPrograma'])->name('establecer_cambio_programa');
//     });

//     Route::post('import/ingresantes-data', [ImportExcelController::class, 'importIngresantes'])->name('import_ingresantes');
// });



// Route::get('/testing_send_email', [EmailController::class, 'SendTestEmail'])->name('SendTestEmail');
// Route::get('/usuarios/get_email',  [UsuarioController::class, 'get_user_email'])->name('usuarios.get_email');


Route::get('/google', [LoginWithGoogleController::class, 'redirectToGoogle'])->name('google');;
Route::get('/google/callback', [LoginWithGoogleController::class, 'handleGoogleCallback']);

