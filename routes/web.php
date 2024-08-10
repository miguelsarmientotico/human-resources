<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\LoginWithGoogleController;
use App\Http\Controllers\LegajoController;
use App\Http\Controllers\UnavaibleController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\SupervisionController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UsuariosRolesController;
use App\Http\Controllers\ArchivoController;
use App\Http\Controllers\CargoLaboralController;
use App\Http\Controllers\DocumentoIdentidadController;
use App\Http\Controllers\EstudioController;
use App\Http\Controllers\FamiliaController;
use App\Http\Controllers\GradoController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\HistorialValidacionesController;
use App\Http\Controllers\IngresoController;
use App\Http\Controllers\IdiomaController;
use App\Http\Controllers\InfoDireccionController;
use App\Http\Controllers\InfoDiscapacidadController;
use App\Http\Controllers\InfoFamiliaController;
use App\Http\Controllers\InfoIdiomaController;
use App\Http\Controllers\InformacionRolController;
use App\Http\Controllers\InfoLicenciaController;
use App\Http\Controllers\PatrimonioConceptosInformacionRolesController;
use App\Http\Controllers\InstitucionController;
use App\Http\Controllers\MimeController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ReconocimientoController;
use App\Http\Controllers\LeyIngresosController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\RolUsuarioController;
use App\Http\Controllers\RolInformacionDocumentoLegajoController;
use App\Http\Controllers\RolInformacionDocumentoLegajoPersonaController;
use App\Http\Controllers\TipoDiscapacidadController;
use App\Http\Controllers\TipoDocumentoArchivoController;
use App\Http\Controllers\TipoDocumentoController;
use App\Http\Controllers\TipoDocumentoLegajoController;
use App\Http\Controllers\TipoFamiliaController;
use App\Http\Controllers\TipoInstitucionController;
use App\Http\Controllers\TipoLicenciaController;
use App\Http\Controllers\TipoPeriodoController;
use App\Http\Controllers\TipoIngresoController;
use App\Http\Controllers\TipoReconocimientoController;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\UbigeoController;
use App\Http\Controllers\DependenciaController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\DocumentoLegajoController;
use App\Http\Controllers\TipoCategoriaController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\BusquedaController;
use App\Http\Controllers\ReporteControllerGeneral;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\TrabajadorController;
use App\Http\Controllers\TipoEventoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\TipoTrabajadorController;
use App\Http\Controllers\CondicionTrabajadorController;
use App\Http\Controllers\CategoriaTrabajadorController;
use App\Http\Controllers\ValidacioneController;
use App\Http\Controllers\EstadoValidacioneController;
use App\Http\Controllers\UsersValidacionesAtencioneController;
use App\Http\Controllers\TempDatoPersonaleController;
use App\Http\Controllers\TipoValidacioneController;
use App\Http\Controllers\TempInfoDiscapacidadeController;
use App\Http\Controllers\TempInfoEstudioController;
use App\Http\Controllers\TempInfoFamiliareController;
use App\Http\Controllers\TempInfoNumeroController;
use App\Http\Controllers\TempInfoVacunaController;
use App\Http\Controllers\TempPersonaController;
use App\Http\Controllers\TempDocumentoIdentidadeController;
use App\Http\Controllers\TempInfoIdiomaController;
use App\Http\Controllers\PatrimonioConceptoController;
use App\Http\Controllers\ConfiguracionControlController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\VerificacionController;
use App\Http\Controllers\BiometricoTempController;
use App\Http\Controllers\TempInfoDireccioneController;
use App\Http\Controllers\PreviaVacacionesController;
use App\Http\Controllers\VacacionesController;
use App\Http\Controllers\PapeletaController;
use App\Http\Controllers\TipoPapeletaController;
use App\Http\Controllers\JustificacionController;
use App\Http\Controllers\GradoAcademicoController;
use App\Http\Controllers\UbicacionDependenciaHistorialeController;
use App\Http\Controllers\ReporteControllerGeneralv;
use App\Http\Controllers\TipoVacunaController;

use App\Http\Controllers\Legajo\PrincipalController;
use App\Http\Controllers\Legajo\DetalleController;
/*
 * Tab de Trabajador Controllers
 */
use App\Http\Controllers\Trabajador\TempVacunacionUserController;

/*
 * Tab de Validaciones Controllers
 */
use App\Http\Controllers\Admin\AutomatizacionValidacionController as AdminAutomatizacionValidacionController;
use App\Http\Controllers\Admin\AutomatizacionValidacionGlobalController as AdminAutomatizacionValidacionGlobalController;

use App\Http\Controllers\TabsController;
use App\Http\Controllers\TabDatosFamiliaresController;
use App\Http\Controllers\TabDatosPersonalesController;
use App\Http\Controllers\TabDatosUbicacionController;
use App\Http\Controllers\TabDatosVacunacionesController;
use App\Http\Controllers\TabDocumentosIdentidadController;
use App\Http\Controllers\TabEstudiosRealizadosController;
use App\Http\Controllers\TabEstudiosAcademicosRealizadosController;
use App\Http\Controllers\TabAnexosController;
use App\Http\Controllers\TabIdiomasDiscapacidadesController;
use App\Http\Controllers\Admin\TabInfoCvController as TabInfoCvController;
use App\Models\Vacaciones;

/*
 * Emision de Documentos Controllers
 */
use App\Http\Controllers\UserEmisoreController;
//Configuracion
use App\Http\Controllers\EmisorTipoController;
use App\Http\Controllers\TipoDocumentoEmitidoController;
use App\Http\Controllers\EmisorUserController;
use App\Http\Controllers\EmisoreController;
use App\Http\Controllers\TipoDocumentoEmisoreController;
use App\Http\Controllers\DocumentoEmisoreController;

//Documentos
use App\Http\Controllers\DocumentoDemoController;

//Control
use App\Exports\VacacionesExport;
use App\Http\Controllers\FormularioDataController;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

//Datos Personales
use App\Http\Controllers\TempCvDatoPersonalController;
use App\Http\Controllers\TempCvEstudioController;
use App\Http\Controllers\TempCvExpDocenciaController;
use App\Http\Controllers\TempCvExpCargoController;
use App\Http\Controllers\TempCvExpExternaController;
use App\Http\Controllers\TempCvExpReconocimientoController;
use App\Http\Controllers\TempCvExpEventoSocialController;
use App\Http\Controllers\TempCvExpPublicacionController;
use App\Http\Controllers\TempCvExpEventoProfesionalController;
use App\Http\Controllers\TempCvExpMembresiaController;
use App\Http\Controllers\TempCvExpActividadServicioController;
use App\Http\Controllers\TempCvExpRegProfesionalController;



//Datos Personales Otros
use App\Http\Controllers\TrabajadorOtrosController;

//Datos TEST
use App\Http\Controllers\StepperDocumentoIdentidadController;
use App\Http\Controllers\ValidacionController;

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

Route::get('/trabajador/faq', function () {
  return Inertia::render('Faq');
})->name('faq');

Route::get('/', function () {
  return redirect('/acceso-admin');
});

Route::get('/acceso-admin', function () {
  return redirect('/acceso-admin');
});

Route::get('/login', function () {
  return redirect('/acceso-admin');
});

Route::get('/acceso-admin', function () {
  return Inertia::render('Auth/LoginAdmin');
})->name('admin.login');

Route::get('/google', [LoginWithGoogleController::class, 'redirectToGoogle'])->name('google');;
Route::get('/google/callback', [LoginWithGoogleController::class, 'handleGoogleCallback']);

Route::get('refreshtokens', [UsuarioController::class, 'refreshCsrfToken']);

Route::name('admin.')->prefix('admin')->group(function () {
  Route::get('/dashboard', [ReporteController::class, 'showDashboard'])->withoutMiddleware(['admin'])->name('dashboard');
  Route::get('escalafon/reportes', [ReporteControllerGeneral::class, 'showReportes'])->withoutMiddleware(['admin'])->name('reportes');
});
//NOTE: Se produce un error en la actualizacion de rutas por el uso de dashboard
//Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
//return Inertia::render('Dashboard');
////})->name('dashboard');

Route::group(['middleware' => ['role:Superadmin']], function () {
  Route::name('escalafon.')->prefix('escalafon')->group(function () {
    Route::get('/reportes', [ReporteControllerGeneral::class, 'index'])->name('reportes');
  });

  //NOTE: Se produce un error en la actualizacion de rutas por el uso de dashboard
  //Route::name('admin.')->prefix('admin')->group(function () {
  //Route::get('/dashboard', [ReporteController::class, 'showDashboard'])->name('dashboard');
  //});

  //NOTE: Se produce un error en la actualizacion de rutas por el uso de dashboard
  //Route::name('trabajador.')->prefix('trabajador')->group(function () {
  //Route::get('/reportes', [ReporteController::class, 'showDashboard'])->name('dashboard');
  //});
});

Route::group(['middleware' => ['role:Trabajador']], function () {
  //NOTE: Se produce un error en la actualizacion de rutas por el uso de dashboard
  //Route::name('admin.')->prefix('admin')->group(function () {
  //Route::get('/dashboard', [ReporteController::class, 'showDashboard'])->name('dashboard');
  //});

  Route::name('trabajador.')->prefix('trabajador')->group(function () {
    Route::get('/datos-personales', [TrabajadorController::class, 'show'])->name('datos-personales.index');
    Route::resource('personales', TrabajadorController::class)->parameters(['personales' => 'personal']);

    // ACTUALIZAR TELEFONO -> PERSONA
    Route::post('/actualizar-numero', [TrabajadorController::class, 'actualizarNumero'])->name('actualizar_numero');
    // ELIMINAR TELEFONO -> PERSONA
    Route::post('/eliminar-numero', [TrabajadorController::class, 'eliminarNumero'])->name('eliminar_numero');
    //------------------------------------------------
    Route::post('/registrar-documento', [TrabajadorController::class, 'registrarDocumento'])->name('registrar_documento');
    Route::post('/actualizar-documento/{documento_identidad}', [TrabajadorController::class, 'actualizarDocumento'])->name('actualizar_documento');
    // CONSULTA ESTUDIOS PERSONA
    Route::get('consulta-estudios/{persona}', [TrabajadorController::class, 'getEstudios'])->name('consulta-estudios');
    // CONSULTA UBICACIONES PERSONA
    Route::get('consulta-ubicaciones/{persona}', [TrabajadorController::class, 'getUbicacionesDetalle'])->name('consulta-ubicaciones');
    // AGREGANDO IDIOMAS CON ARCHIVOS
    Route::post('/registrar-idioma', [TrabajadorController::class, 'registrarIdioma'])->name('registrar_idioma');
    // AGREGANDO TICs CON ARCHIVOS
    Route::post('/registrar-tics', [TrabajadorController::class, 'registrarTics'])->name('registrar_tics');
    // AGREGANDO TICS CON ARCHIVOS
    Route::post('/registrar-vacunas', [TrabajadorController::class, 'registrarVacunas'])->name('registrar_vacunas');
    // AGREGANDO DISCAPACIDADES CON ARCHIVOS
    Route::post('/registrar-discapacidad', [TrabajadorController::class, 'registrarDiscapacidad'])->name('registrar_discapacidad');
    // CONSULTA FAMILIARES PERSONA
    Route::get('consulta-familiar/{persona}', [TrabajadorController::class, 'getFamiliar'])->name('consulta-familiar');
    // AGREGANDO DIRECCIONES
    Route::post('/registrar-direcciones', [TrabajadorController::class, 'registrarDirecciones'])->name('registrar_direcciones');
    Route::post('/actualizar-direccion/{persona}', [TrabajadorController::class, 'actualizarDireccion'])->name('actualizar_direccion');
    // AGREGANDO ESTUDIO CON ARCHIVOS
    Route::post('/registrar-estudio', [TrabajadorController::class, 'registrarEstudio'])->name('registrar_estudio');
    // ELIMINAR ESTUDIO CON ARCHIVOS
    Route::post('/eliminar-estudio', [TrabajadorController::class, 'eliminarEstudio'])->name('eliminar_estudio');
    // AGREGANDO ESTUDIO ACADEMICOS CON ARCHIVOS
    Route::post('/registrar-grados-estudio', [TrabajadorController::class, 'registrarGradosEstudio'])->name('registrar_grados_estudio');
    // AGREGANDO CV
    Route::post('/registrar-cv', [TrabajadorController::class, 'registrarCv'])->name('registrar_cv');
    // AGREGANDO FOTO
    Route::post('/registrar-foto', [TrabajadorController::class, 'registrarFoto'])->name('registrar_foto');
    // AGREGANDO PARTIDA NACIMIENTO
    Route::post('/registrar-pn', [TrabajadorController::class, 'registrarPn'])->name('registrar_pn');
    // ACTUALIZANDO ESTUDIO CON ARCHIVOS
    Route::post('/actualizar-estudio/{registro_estudio}', [TrabajadorController::class, 'actualizarEstudio'])->name('actualizar_estudio');
    // ACTUALIZANDO GRADO ESTUDIO CON ARCHIVOS
    Route::post('/actualizar-grado-estudio/{registro_estudio}', [TrabajadorController::class, 'actualizarGradoEstudio'])->name('actualizar_grado_estudio');
    // ACTUALIZANDO IDIOMAS
    Route::post('/actualizar-idioma/{registro_idioma}', [TrabajadorController::class, 'actualizarIdioma'])->name('actualizar_idioma');
    // ACTUALIZANDO TICs
    Route::post('/actualizar-tic/{registro_tics}', [TrabajadorController::class, 'actualizarTics'])->name('actualizar_tics');

    // ELIMINAR TICs
    Route::post('/eliminar-tics/{tic}', [TrabajadorController::class, 'eliminarTics'])->name('eliminar-tics');
    // ELIMINAR IDIOMA
    Route::post('/eliminar-idioma/{idioma}', [TrabajadorController::class, 'eliminarIdioma'])->name('eliminar-idioma');
    // ELIMINAR Documento Identidad
    Route::post('/eliminar-documento/{doc}', [TrabajadorController::class, 'eliminarDocumento'])->name('eliminar-documento');
    // ELIMINAR DISCAPACIONDAD
    Route::post('/eliminar-discapacidad/{discapacidad}', [TrabajadorController::class, 'eliminarDiscapacidad'])->name('eliminar-discapacidad');
    // ACTUALIZANDO DISCAPACIDADES
    Route::post('/actualizar-discapacidad/{registro_discapacidad}', [TrabajadorController::class, 'actualizarDiscapacidad'])->name('actualizar_discapacidad');
    // ACTUALIZANDO VACUNAS
    Route::post('/actualizar-vacuna', [TrabajadorController::class, 'actualizarVacuna'])->name('actualizar_vacuna');
    // AGREGANDO FAMILIARES
    Route::post('/registrar-familiar', [TrabajadorController::class, 'registrarFamiliar'])->name('registrar_familiar');
    // ACTUALIZANDO FAMILIAR
    Route::post('/actualizar-familiar/{familiar}', [TrabajadorController::class, 'actualizarFamiliar'])->name('actualizar_familiar');
    // AGREGANDO CONTACTO EMERGENCIA
    Route::post('/registrar-contacto-emergencia', [TrabajadorController::class, 'registrarContactoEmergencia'])->name('registrar_contacto_emergencia');
    Route::get('/actualizar-contactor-emergencia-general', [PersonalController::class, 'actualizarContactoEmergenciaGeneral'])->name('actualizar-contactor-emergencia-general');
    // ACTUALIZANDO CONTACTO EMERGENCIA
    Route::post('/actualizar-contacto-emergencia/{familiar}', [TrabajadorController::class, 'actualizarContactoEmergencia'])->name('actualizar_contacto_emergencia');
    // ACTUALIZANDO DOCUMENTOS GENERAL
    Route::get('/actualizar-documentos-general', [TrabajadorController::class, 'actualizarDocumentos'])->name('actualizar_documentos_general');
    // ACTUALIZANDO IDIOMAS GENERAL
    Route::get('/actualizar-idiomas-general', [TrabajadorController::class, 'actualizarIdiomas'])->name('actualizar_idiomas_general');
    // ACTUALIZANDO DISCAPACIDADES GENERAL
    Route::get('/actualizar-discapacidades-general', [TrabajadorController::class, 'actualizarDiscapacidades'])->name('actualizar_discapacidades_general');
    // ACTUALIZANDO ESTUDIOS GENERAL
    Route::get('/actualizar-estudios-general', [TrabajadorController::class, 'actualizarEstudios'])->name('actualizar_estudios_general');
    // ACTUALIZANDO GRADO ESTUDIOS GENERAL
    Route::get('/actualizar-grado-estudios-general', [TrabajadorController::class, 'actualizarGradoEstudios'])->name('actualizar_grado_estudios_general');
    // ACTUALIZANDO GRADO ESTUDIOS GENERAL
    Route::post('/eliminar-grado-estudios-general', [TrabajadorController::class, 'eliminarGradoEstudios'])->name('eliminar_grado_estudios_general');
    // ACTUALIZANDO GRADO ESTUDIOS GENERAL
    Route::post('/eliminar-familiar-nuevo', [TrabajadorController::class, 'eliminarFamiliarNuevo'])->name('eliminar_familiar_nuevo');
    // ACTUALIZANDO FAMILIARES GENERAL
    Route::get('/actualizar-familiares-general', [TrabajadorController::class, 'actualizarFamiliares'])->name('actualizar_familiares_general');
    // ACTUALIZANDO CV
    Route::post('/actualizar-cv', [TrabajadorController::class, 'actualizarCv'])->name('actualizar_cv');
    // ACTUALIZANDO FOTO
    Route::post('/actualizar-foto', [TrabajadorController::class, 'actualizarFoto'])->name('actualizar_foto');
    // ACTUALIZANDO PARTIDA NACIMIENTO
    Route::post('/actualizar-pn', [TrabajadorController::class, 'actualizarPn'])->name('actualizar_pn');
    Route::get('/actualizar-tics-general', [PersonalController::class, 'actualizarTics'])->name('actualizar_tics_general');

    // CV DATOS PERONALES
    Route::get('/datos-personales-otros', [TrabajadorOtrosController::class, 'show'])->name('datos-personales-otros.index');
    // Route::resource('cvpersonales', TempCvDatoPersonalController::class)->parameters(['cvpersonales' => 'cvpersonale']);
    // // CV EDUCACION
    // Route::resource('cveducaciones', TempCvEstudioController::class)->parameters(['cveducaciones' => 'cveducacion']);
    // Route::post('/actualizar-docente-estudio/{registro_estudio}', [TempCvEstudioController::class, 'actualizarEstudioDocente'])->name('actualizar-docente-estudio');
    // CV EXPERIENCIA DOCENTE
    Route::resource('cvexpdocentes', TempCvExpDocenciaController::class)->parameters(['cvexpdocentes' => 'cvexpdocente']);
    Route::post('/actualizar-exp-docente/{registro_experiencia}', [TempCvExpDocenciaController::class, 'actualizarExperienciaDocente'])->name('actualizar-exp-docente');
    Route::post('/eliminar-experiencia-docente/{experiencia}', [TempCvExpDocenciaController::class, 'eliminarExperiencia'])->name('eliminar-experiencia-docente');

    // CV CARGO DOCENTE
    Route::resource('cvcargodocentes', TempCvExpCargoController::class)->parameters(['cvcargodocentes' => 'cvcargodocente']);
    Route::post('/actualizar-cargo-docente/{registro_cargo}', [TempCvExpCargoController::class, 'actualizarCargoDocente'])->name('actualizar-cargo-docente');
    Route::post('/eliminar-cargo-docente/{cargo}', [TempCvExpCargoController::class, 'eliminarCargo'])->name('eliminar-cargo-docente');
    // CV MEMBRESIA
    Route::resource('cvmembresiadocentes', TempCvExpMembresiaController::class)->parameters(['cvmembresiadocentes' => 'cvmembresiadocente']);
    Route::post('/actualizar-membresia-docente/{registro_cargo}', [TempCvExpMembresiaController::class, 'actualizarMembresiaDocente'])->name('actualizar-membresia-docente');
    Route::post('/eliminar-membresia-docente/{membresia}', [TempCvExpMembresiaController::class, 'eliminarMembresia'])->name('eliminar-membresia-docente');

    // CV RECONOCIMIENTO HONORES
    Route::resource('cvreconocimientodocentes', TempCvExpReconocimientoController::class)->parameters(['cvreconocimientodocentes' => 'cvreconocimientodocente']);
    Route::post('/actualizar-reconocimiento-docente/{registro_cargo}', [TempCvExpReconocimientoController::class, 'actualizarReconocimientoDocente'])->name('actualizar-reconocimiento-docente');
    Route::post('/eliminar-honores-docente/{actividad}', [TempCvExpReconocimientoController::class, 'eliminarHonore'])->name('eliminar-honores-docente');

    // CV ACTIVIDAD SOCIAL
    Route::resource('cveventosocialdocentes', TempCvExpEventoSocialController::class)->parameters(['cveventosocialdocentes' => 'cveventosocialdocente']);
    Route::post('/actualizar-evento-social-docente/{registro_cargo}', [TempCvExpEventoSocialController::class, 'actualizarEventoSocialDocente'])->name('actualizar-evento-social-docente');
    Route::post('/eliminar-actividad-docente/{actividad}', [TempCvExpEventoSocialController::class, 'eliminarActividad'])->name('eliminar-actividad-docente');

    // CV PUBLICACIONES
    Route::resource('cvpublicacionesdocentes', TempCvExpPublicacionController::class)->parameters(['cvpublicacionesdocentes' => 'cvpublicacionesdocente']);
    Route::post('/actualizar-publicacion-docente/{registro_cargo}', [TempCvExpPublicacionController::class, 'actualizarPublicacionDocente'])->name('actualizar-publicacion-docente');
    Route::post('/eliminar-publicacion-docente/{publicacion}', [TempCvExpPublicacionController::class, 'eliminarPublicacion'])->name('eliminar-publicacion-docente');

    // CV EVENTOS PROFESIONALES
    Route::resource('cveventosdocentes', TempCvExpEventoProfesionalController::class)->parameters(['cveventosdocentes' => 'cveventosdocente']);
    Route::post('/actualizar-eventos-docente/{registro_cargo}', [TempCvExpEventoProfesionalController::class, 'actualizarEventoDocente'])->name('actualizar-eventos-docente');
    Route::post('/eliminar-eventos-docente/{evento}', [TempCvExpEventoProfesionalController::class, 'eliminarEvento'])->name('eliminar-eventos-docente');

    // CV EXPERIENCIAS EXTERNAS
    Route::resource('cvexperienciadocentes', TempCvExpExternaController::class)->parameters(['cvexperienciadocentes' => 'cvexperienciadocente']);
    Route::post('/actualizar-experiencia-docente/{registro_cargo}', [TempCvExpExternaController::class, 'actualizarExperienciaDocente'])->name('actualizar-experiencia-docente');
    Route::post('/eliminar-experiencia-externa/{experiencia}', [TempCvExpExternaController::class, 'eliminarExperienciaExt'])->name('eliminar-experiencia-externa');

    // CV ACTIVIDADES DE SERVICIO
    Route::resource('cvserviciodocentes', TempCvExpActividadServicioController::class)->parameters(['cvserviciodocentes' => 'cvserviciodocente']);
    Route::post('/actualizar-servicio-docente/{registro_cargo}', [TempCvExpActividadServicioController::class, 'actualizarServicioDocente'])->name('actualizar-servicio-docente');

    // CV REGISTRO PROFESIONAL
    Route::resource('cvregistrodocentes', TempCvExpRegProfesionalController::class)->parameters(['cvregistrodocentes' => 'cvregistrodocente']);
    Route::post('/actualizar-registro-docente/{registro_cargo}', [TempCvExpRegProfesionalController::class, 'actualizarRegistroDocente'])->name('actualizar-registro-docente');
    Route::post('/eliminar-registro-docente/{docente}', [TempCvExpRegProfesionalController::class, 'eliminarRegistro'])->name('eliminar-registro-docente');

    // DECLARACION JURADA
    Route::post('/cargar-declaracion-jurada', [TrabajadorController::class, 'cargarDeclaracionJurada'])->name('cargar-declaracion-jurada');
    //Route::post('/registrar-cv-personales', [CvDatoPersonalController::class, 'registrarCvPersonales'])->name('registrar_cv_personales');

    //NUEVAS RUTAS DE PRUEBA
    // DOC_IDENTIDADES
    Route::resource('documentoidentidades', StepperDocumentoIdentidadController::class)->parameters(['documentoidentidades' => 'documentoidentidades']);
    Route::post('/actualizar-documentoidentidades/{documentoidentidade}', [StepperDocumentoIdentidadController::class, 'actualizarDocumentosIdentidades'])->name('actualizar-documentoidentidades');
    Route::post('/eliminar-documentoidentidades/{documentoidentidade}', [StepperDocumentoIdentidadController::class, 'eliminarDocumentoIdentidades'])->name('eliminar-documentoidentidades');
  });
});

Route::group(['middleware' => ['role:Escalafon|Visitante|Trabajador|Presentacion']], function () {
  Route::name('escalafon.')->prefix('escalafon')->group(function () {
    Route::name('trabajador.')->prefix('trabajador')->group(function () {
      Route::name('vacunacion.')->prefix('vacunacion')->group(function () {
        Route::get('/tipos', [TipoVacunaController::class, 'listWithValueAndLabel'])->name('tipos');
        Route::get('/{id}', [TempVacunacionUserController::class, 'findByInfoValidacionId'])->name('find_by_info_validacion_id');
        Route::post('', [TempVacunacionUserController::class, 'create'])->name('create');
        Route::post('/actualizar', [TempVacunacionUserController::class, 'update'])->name('update');
        Route::delete('/{id}', [TempVacunacionUserController::class, 'delete'])->name('delete');
      });
    });

    /** ESTA SECCION DE LEGAJOS ESTA FUNCIONANDO, NO TOCAR: */
    Route::post('/personales/{personal}/restaurar', [PersonalController::class, 'restore'])->name('legajos.restore');
    Route::resource('personales', PersonalController::class)->parameters(['personales' => 'personal']);
    //CONSULTA PATRIMONIO DETALLE
    Route::get('mi-patrimonios/{ingreso}', [PatrimonioConceptoController::class, 'getPatrimonioDetalle'])->name('consulta-patrimonios');
    //CONSULTA PERSONA DETALLE
    Route::get('consulta-persona/{persona}', [PersonalController::class, 'getPersonaDetalle'])->name('consulta-persona');
    Route::get('consulta-documentos/{persona}', [PersonalController::class, 'getDocumentosDetalle'])->name('consulta-documentos');
    // CONSULTA UBICACIONES PERSONA
    Route::get('consulta-ubicaciones/{persona}', [PersonalController::class, 'getUbicacionesDetalle'])->name('consulta-ubicaciones');
    // CONSULTA IDIOMAS PERSONA
    Route::get('consulta-idiomas/{persona}', [PersonalController::class, 'getIdiomas'])->name('consulta-idiomas');
    // CONSULTA ESTUDIOS PERSONA
    Route::get('consulta-estudios/{persona}', [PersonalController::class, 'getEstudios'])->name('consulta-estudios');
    // CONSULTA FAMILIARES PERSONA
    Route::get('consulta-familiar/{persona}', [PersonalController::class, 'getFamiliar'])->name('consulta-familiar');
    // CONSULTA DISCAPACIDADES
    Route::get('consulta-discapacidad/{persona}', [PersonalController::class, 'getDiscapacidad'])->name('consulta-discapacidad');
    // AGREGANDO DOCUMENTO IDENTIDAD CON ARCHIVOS
    Route::post('/registrar-documento', [PersonalController::class, 'registrarDocumento'])->name('registrar_documento');
    // AGREGANDO IDIOMAS CON ARCHIVOS
    Route::post('/registrar-idioma', [PersonalController::class, 'registrarIdioma'])->name('registrar_idioma');
    // AGREGANDO DISCAPACIDADES CON ARCHIVOS
    Route::post('/registrar-discapacidad', [PersonalController::class, 'registrarDiscapacidad'])->name('registrar_discapacidad');
    // AGREGANDO ESTUDIO CON ARCHIVOS
    Route::post('/registrar-estudio', [PersonalController::class, 'registrarEstudio'])->name('registrar_estudio');
    // AGREGANDO GRADO ACADEMICO ESTUDIO CON ARCHIVOS
    Route::post('/registrar-grados-estudio', [PersonalController::class, 'registrarGradoEstudio'])->name('registrar_grado_estudio');
    // AGREGANDO DIRECCIONES
    Route::post('/registrar-direcciones', [PersonalController::class, 'registrarDirecciones'])->name('registrar_direcciones');
    // AGREGANDO FAMILIARES
    Route::post('/registrar-familiar', [PersonalController::class, 'registrarFamiliar'])->name('registrar_familiar');
    // AGREGANDO VACUNAS
    Route::post('/registrar-vacunas', [PersonalController::class, 'registrarVacunas'])->name('registrar_vacunas');
    // AGREGANDO NUMEROS
    Route::post('/registrar-numeros', [PersonalController::class, 'registrarNumeros'])->name('registrar_numeros');
    // AGREGANDO DATOS MEDICOS
    Route::post('/registrar-datos-medicos', [PersonalController::class, 'registrarDatosMedicos'])->name('registrar_datos_medicos');
    // AGREGANDO CONTACTO EMERGENCIA
    Route::post('/registrar-contacto-emergencia', [PersonalController::class, 'registrarContactoEmergencia'])->name('registrar_contacto_emergencia');
    // ACTUALIZANDO CONTACTO EMERGENCIA
    Route::post('/actualizar-contacto-emergencia/{familiar}', [PersonalController::class, 'actualizarContactoEmergencia'])->name('actualizar_contacto_emergencia');
    // ACTUALIZANDO DOCUMENTO IDENTIDAD CON ARCHIVOS
    Route::post('/actualizar-documento/{documento_identidad}', [PersonalController::class, 'actualizarDocumento'])->name('actualizar_documento');
    // ACTUALIZANDO IDIOMAS CON ARCHIVOS
    Route::post('/actualizar-idioma/{registro_idioma}', [PersonalController::class, 'actualizarIdioma'])->name('actualizar_idioma');
    // ACTUALIZANDO DISCAPACIDADES CON ARCHIVOS
    Route::post('/actualizar-tic/{registro_tics}', [TrabajadorController::class, 'actualizarTics'])->name('actualizar_tics');
    Route::post('/actualizar-discapacidad/{registro_discapacidad}', [PersonalController::class, 'actualizarDiscapacidad'])->name('actualizar_discapacidad');
    // ACTUALIZANDO ESTUDIO CON ARCHIVOS
    Route::post('/actualizar-estudio/{registro_estudio}', [PersonalController::class, 'actualizarEstudio'])->name('actualizar_estudio');
    // ACTUALIZANDO GRADO ESTUDIO CON ARCHIVOS
    Route::post('/actualizar-grado-estudio/{registro_estudio}', [PersonalController::class, 'actualizarGradoEstudio'])->name('actualizar_grado_estudio');

    // ACTUALIZANDO DIRECCIONES
    Route::post('/actualizar-direccion/{persona}', [PersonalController::class, 'actualizarDireccion'])->name('actualizar_direccion');
    // ACTUALIZANDO FAMILIAR
    Route::post('/actualizar-familiar/{familiar}', [PersonalController::class, 'actualizarFamiliar'])->name('actualizar_familiar');
    // ACTUALIZANDO VACUNAS
    Route::post('/actualizar-vacuna', [PersonalController::class, 'actualizarVacuna'])->name('actualizar_vacuna');
    // ACTUALIZAR TELEFONO -> PERSONA
    Route::post('/actualizar-numero', [PersonalController::class, 'actualizarNumero'])->name('actualizar_numero');
    // ELIMINAR TELEFONO -> PERSONA
    Route::post('/eliminar-numero', [PersonalController::class, 'eliminarNumero'])->name('eliminar_numero');
    // ACTUALIZAR DATOS MEDICOS
    Route::post('/actualizar-datos-medicos', [PersonalController::class, 'actualizarDatosMedicos'])->name('actualizar_datos_medicos');
    Route::get('/actualizar-idiomas-general', [PersonalController::class, 'actualizarIdiomas'])->name('actualizar_idiomas_general');
    Route::get('/actualizar-tics-general', [PersonalController::class, 'actualizarTics'])->name('actualizar_tics_general');
    Route::get('/actualizar-contactor-emergencia-general', [PersonalController::class, 'actualizarContactoEmergenciaGeneral'])->name('actualizar-contactor-emergencia-general');
    Route::get('/actualizar-discapacidades-general', [PersonalController::class, 'actualizarDiscapacidades'])->name('actualizar_discapacidades_general');
    Route::get('/actualizar-estudios-general', [PersonalController::class, 'actualizarEstudios'])->name('actualizar_estudios_general');
    Route::get('/actualizar-grado-estudios-general', [PersonalController::class, 'actualizarGradoEstudios'])->name('actualizar_grado_estudios_general');
    Route::get('/actualizar-estudios-academicos-general', [PersonalController::class, 'actualizarEstudiosAcademicos'])->name('actualizar_estudios_academicos_general');

    Route::get('/actualizar-documentos-general', [PersonalController::class, 'actualizarDocumentos'])->name('actualizar_documentos_general');

    Route::post('/estudios/{estudio}/restaurar', [EstudiosController::class, 'restore'])->name('estudios.restore');
    Route::resource('estudios', EstudiosController::class);

    Route::post('/historiales/{historial}/restaurar', [HistorialController::class, 'restore'])->name('historiales.restore');
    Route::resource('historiales', HistorialController::class);
    Route::get('/historiales/export', [HistorialController::class, 'exportHistorial'])->name('historiales.export');

    Route::get('/historialrol/{rol_informacion_documento_legajo}', [HistorialController::class, 'historialrol'])->name('historialrol');

    Route::get('/informacionrol/{rol_infomacion_documento_legajo}', [InformacionRolController::class, 'informacionrol'])->name('informacionrol');
    Route::get('/informacionrolcreate/{rol_informacion_documento_legajo}', [InformacionRolController::class, 'informacionrolcreate'])->name('informacionrolcreate');
    Route::get('/informacionrolshow/{informacion_rol}', [InformacionRolController::class, 'informacionrolshow'])->name('informacionrolshow');
    Route::put('/informacionrolupdate/{informacion_rol}', [InformacionRolController::class, 'informacionrolupdate'])->name('informacionrolupdate');

    Route::get('/historialinformacionrol/{informacion_role}', [HistorialController::class, 'historialinformacionrol'])->name('historialinformacionrol');
    Route::get('/historialinformacionrolcreate/{informacion_role}', [HistorialController::class, 'historialinformacionrolcreate'])->name('historialinformacionrolcreate');
    Route::get('/historialinformacionrolshow/{historiale}', [HistorialController::class, 'historialinformacionrolshow'])->name('historialinformacionrolshow');
    Route::post('/historialinformacionrolupdate/{historiale}', [HistorialController::class, 'historialinformacionrolupdate'])->name('historialinformacionrolupdate');
    //Route::post('/historialinformacionrolupdate/{historiale}', [HistorialController::class, 'historialinformacionrolupdate'])->name('historialinformacionrolupdate');

    Route::get('/historial_rol_show/{rol_informacion_documento_legajo}', [HistorialController::class, 'historialrolshow'])->name('historial_rol_show');
    Route::get('/historial_rol_index', [HistorialController::class, 'historialrolindex'])->name('historial_rol_index');

    Route::get('/historial_puesto_laboral_show/{persona}', [HistorialController::class, 'historialpuestolaboralshow'])->name('historial_puesto_laboral_show');
    Route::get('/historial_puesto_laboral_index', [HistorialController::class, 'historialpuestolaboralindex'])->name('historial_puesto_laboral_index');

    Route::post('/ingresos/{ingreso}/restaurar', [IngresoController::class, 'restore'])->name('ingresos.restore');
    Route::resource('ingresos', IngresoController::class);

    Route::get('/ingresoinformacionrol/{informacion_role}', [IngresoController::class, 'ingresoinformacionrol'])->name('ingresoinformacionrol');
    Route::get('/ingresoinformacionrolcreate/{informacion_role}', [IngresoController::class, 'ingresoinformacionrolcreate'])->name('ingresoinformacionrolcreate');

    Route::get('/ingresoinformacionrolshow/{ingreso}', [IngresoController::class, 'ingresoinformacionrolshow'])->name('ingresoinformacionrolshow');
    Route::put('/ingresoinformacionrolupdate/{ingreso}', [IngresoController::class, 'ingresoinformacionrolupdate'])->name('ingresoinformacionrolupdate');

    Route::post('/reconocimientos/{reconocimiento}/restaurar', [ReconocimientoController::class, 'restore'])->name('reconocimientos.restore');
    Route::resource('reconocimientos', ReconocimientoController::class);

    Route::get('/reconocimientorol/{rol_informacion_documento_legajo}', [ReconocimientoController::class, 'reconocimientorol'])->name('reconocimientorol');

    Route::get('/reconocimientoinformacionrol/{informacion_role}', [ReconocimientoController::class, 'reconocimientoinformacionrol'])->name('reconocimientoinformacionrol');
    Route::get('/reconocimientoinformacionrolcreate/{informacion_role}', [ReconocimientoController::class, 'reconocimientoinformacionrolcreate'])->name('reconocimientoinformacionrolcreate');
    Route::get('/reconocimientoinformacionrolshow/{reconocimiento}', [ReconocimientoController::class, 'reconocimientoinformacionrolshow'])->name('reconocimientoinformacionrolshow');
    Route::put('/reconocimientoinformacionrolupdate/{reconocimiento}', [ReconocimientoController::class, 'reconocimientoinformacionrolupdate'])->name('reconocimientoinformacionrolupdate');


    Route::post('/informacion_roles/{informacion_role}/restaurar', [InformacionRolController::class, 'restore'])->name('informacion_roles.restore');
    Route::resource('informacion_roles', InformacionRolController::class);
    Route::get('/informacion_roles_create/{rol_informacion_documento_legajo}', [InformacionRolController::class, 'createSpecific'])->name('informacion_roles_create');
    Route::get('/informacion_roles_show/{informacion_role}', [InformacionRolController::class, 'showSpecific'])->name('informacion_roles_show');
    Route::post('/informacion_roles_activar/{informacion_role}', [InformacionRolController::class, 'activarInformacionRol'])->name('informacion_roles.activar');

    Route::get('/informacion_roles/actual/{rol_informacion_documento_legajo}', [InformacionRolController::class, 'actual'])->name('informacion_roles.actual');

    Route::get('/informacion_rol_ridl/{rol_informacion_documento_legajo}', [InformacionRolController::class, 'informacionrolridl'])->name('informacionrolridl');
    Route::get('/informacion_rol_ridl_create/{rol_informacion_documento_legajo}', [InformacionRolController::class, 'informacionrolridlcreate'])->name('informacionrolridlcreate');
    Route::get('/informacion_rol_ridl_show/{rol_informacion_documento_legajo}', [InformacionRolController::class, 'informacionrolridlshow'])->name('informacionrolridlshow');

    Route::post('/rol_informacion_documento_legajos/{rol_informacion_documento_legajo}/restaurar', [RolInformacionDocumentoLegajoController::class, 'restore'])->name('rol_informacion_documento_legajos.restore');
    Route::resource('rol_informacion_documento_legajos', RolInformacionDocumentoLegajoController::class);

    Route::name('puestos_laborales.')->prefix('puestos_laborales')->group(function () {
      Route::get('/principal/{persona}', [PrincipalController::class, 'index'])->name('principal');
      Route::get('/detalle_persona/{persona}', [DetalleController::class, 'createPuesto'])->name('detalle_persona');
      Route::get('/detalle_rol/{rol_informacion_documento_legajo}', [DetalleController::class, 'updatePuesto'])->name('detalle_rol');
      Route::post('/detalle_persona/save', [DetalleController::class, 'store'])->name('detalle_persona.save');
      Route::put('/detalle_persona/update/{id}', [DetalleController::class, 'update'])->name('detalle_persona.update');
      Route::get('/ubicaciones/{id}', [DetalleController::class, 'ubicacionDetalle'])->name('ubicacion_detalle');
      Route::delete('/ubicaciones/{ubicacion_dependencia_historial}', [DetalleController::class, 'ubicacionDestroy'])->name('ubicacion_destroy');
      Route::post('/ubicaciones', [DetalleController::class, 'ubicacionStore'])->name('ubicacion_store');
      Route::post('/ubicaciones/{ubicacione}/restaurar', [DetalleController::class, 'ubicacionRestore'])->name('ubicacion_restore');
      Route::patch('/ubicaciones/{ubicacion_dependencia_historial}', [DetalleController::class, 'ubicacionUpdate'])->name('ubicacion_update');
    });


    Route::get('/rol_informacion_documento_legajo_persona/{persona}', [RolInformacionDocumentoLegajoController::class, 'rolinformaciondocumentolegajopersona'])->name('rolinformaciondocumentolegajopersona');
    Route::get('/rol_informacion_documento_legajo_persona_create/{persona}', [RolInformacionDocumentoLegajoController::class, 'rolinformaciondocumentolegajopersonacreate'])->name('rolinformaciondocumentolegajopersonacreate');
    Route::get('/rol_informacion_documento_legajo_persona_show/{rol_informacion_documento_legajo}', [RolInformacionDocumentoLegajoController::class, 'rolinformaciondocumentolegajopersonashow'])->name('rolinformaciondocumentolegajopersonashow');

    Route::get('/ubicacion_dependencia_historiales_create', [UbicacionDependenciaHistorialeController::class, 'create'])->name('ubicacion_dependencia_historiales_create');

    Route::post('/rol_informacion_documento_legajo_patrimonio_concepto_create', [RolInformacionDocumentoLegajoController::class, 'rolinformaciondocumentolegajoPatrimonioConceptocreate'])->name('rolinformaciondocumentolegajopatrimonioconceptocreate');
    Route::delete('/eliminar_concepto/{concepto}', [RolInformacionDocumentoLegajoController::class, 'destroy'])->name('conceptoEliminar');

    Route::post('rol_informacion_documento_legajo_patrimonio_concepto_lista/{concepto}', [RolInformacionDocumentoLegajoController::class, 'listarPatrimonioConcepto'])->name('rol_informacion_documento_legajo_patrimonio_concepto_lista');

    // Route::post('/actualizar-contacto-emergencia/{familiar}', [TrabajadorController::class, 'actualizarContactoEmergencia'])->name('actualizar_contacto_emergencia');

    Route::post('/leyes/{leye}/restaurar', [RolInformacionDocumentoLegajoController::class, 'restore'])->name('leyes.restore');
    Route::resource('leyes', RolInformacionDocumentoLegajoController::class);

    Route::post('/rol_informacion_documento_legajo_persona_rolstore', [RolInformacionDocumentoLegajoController::class, 'rolstore'])->name('rolstore');
    Route::post('/rol_informacion_documento_legajo_persona_informacionrol', [RolInformacionDocumentoLegajoController::class, 'rolinformacionstore'])->name('rolinformacionstore');
    Route::put('/rol_informacion_documento_legajo_persona_rolupdate/{rol_informacion_documento_legajo}', [RolInformacionDocumentoLegajoController::class, 'rolupdate'])->name('rolupdate');
    Route::put('/rol_informacion_documento_legajo_persona_informacionrolupdate/{informacion_role}', [RolInformacionDocumentoLegajoController::class, 'rolinformacionupdate'])->name('rolinformacionupdate');

    Route::post('/archivos/{archivo}/restaurar', [ArchivosController::class, 'restore'])->name('archivos.restore');
    Route::resource('archivos', ArchivosController::class);

    Route::post('/ubigeos/{ubigeo}/restaurar', [UbigeoController::class, 'restore'])->name('ubigeos.restore');
    Route::resource('ubigeos', UbigeoController::class);

    Route::post('/ubicaciones/{ubicacione}/restaurar', [UbicacionController::class, 'restore'])->name('ubicaciones.restore');
    Route::resource('ubicaciones', UbicacionController::class);

    Route::post('/tipo_reconocimientos/{tipo_reconocimiento}/restaurar', [TipoReconocimientoController::class, 'restore'])->name('tipo_reconocimientos.restore');
    Route::resource('tipo_reconocimientos', TipoReconocimientoController::class);

    Route::post('/tipo_periodos/{tipo_periodo}/restaurar', [TipoPeriodoController::class, 'restore'])->name('tipo_periodos.restore');
    Route::resource('tipo_periodos', TipoPeriodoController::class);

    Route::post('/tipo_licencias/{tipo_licencia}/restaurar', [TipoLicenciaController::class, 'restore'])->name('tipo_licencias.restore');
    Route::resource('tipo_licencias', TipoLicenciaController::class);

    Route::post('/tipo_instituciones/{tipo_institucione}/restaurar', [TipoInstitucionController::class, 'restore'])->name('tipo_instituciones.restore');
    Route::resource('tipo_instituciones', TipoInstitucionController::class);

    Route::post('/tipo_ingresos/{tipo_ingreso}/restaurar', [TipoIngresoController::class, 'restore'])->name('tipo_ingresos.restore');
    Route::resource('tipo_ingresos', TipoIngresoController::class);

    Route::post('/tipo_categorias/{tipo_categoria}/restaurar', [TipoCategoriaController::class, 'restore'])->name('tipo_categorias.restore');
    Route::resource('tipo_categorias', TipoCategoriaController::class);

    Route::post('/tipo_familias/{tipo_familia}/restaurar', [TipoFamiliaController::class, 'restore'])->name('tipo_familias.restore');
    Route::resource('tipo_familias', TipoFamiliaController::class);

    Route::post('/documento_legajos/{documento_legajo}/restaurar', [DocumentoLegajoController::class, 'restore'])->name('documento_legajos.restore');
    Route::resource('documento_legajos', DocumentoLegajoController::class);

    Route::post('/tipo_documentos/{tipo_documento}/restaurar', [TipoDocumentoController::class, 'restore'])->name('tipo_documentos.restore');
    Route::resource('tipo_documentos', TipoDocumentoController::class);

    Route::post('/tipo_documento_legajos/{tipo_documento_legajo}/restaurar', [TipoDocumentoLegajoController::class, 'restore'])->name('tipo_documento_legajos.restore');
    Route::resource('tipo_documento_legajos', TipoDocumentoLegajoController::class);

    Route::post('/tipo_discapacidades/{tipo_discapacidade}/restaurar', [TipoDiscapacidadController::class, 'restore'])->name('tipo_discapacidades.restore');
    Route::resource('tipo_discapacidades', TipoDiscapacidadController::class);

    Route::post('/personas/{persona}/restaurar', [PersonaController::class, 'restore'])->name('personas.restore');
    Route::resource('personas', PersonaController::class);

    Route::post('/instituciones/{institucion}/restaurar', [InstitucionController::class, 'restore'])->name('instituciones.restore');
    Route::resource('instituciones', InstitucionController::class);

    Route::post('/info_licencias/{info_licencia}/restaurar', [InfoLicenciaController::class, 'restore'])->name('info_licencias.restore');
    Route::resource('info_licencias', InfoLicenciaController::class);

    Route::post('/info_idiomas/{info_idioma}/restaurar', [InfoIdiomaController::class, 'restore'])->name('info_idiomas.restore');
    Route::resource('info_idiomas', InfoIdiomaController::class);

    Route::post('/info_discapacidades/{info_discapacidad}/restaurar', [InfoDiscapacidadController::class, 'restore'])->name('info_discapacidades.restore');
    Route::resource('info_discapacidades', InfoDiscapacidadController::class);

    Route::post('/info_direcciones/{info_direccion}/restaurar', [InfoDireccionController::class, 'restore'])->name('info_direcciones.restore');
    Route::resource('info_direcciones', InfoDireccionController::class);

    Route::post('/idiomas/{idioma}/restaurar', [IdiomaController::class, 'restore'])->name('idiomas.restore');
    Route::resource('idiomas', IdiomaController::class);

    Route::post('/historiales/{historial}/restaurar', [HistorialController::class, 'restore'])->name('historiales.restore');
    Route::resource('historiales', HistorialController::class);

    Route::post('/grados/{grado}/restaurar', [GradoController::class, 'restore'])->name('grados.restore');
    Route::resource('grados', GradoController::class);
    Route::post('/grados_academicos/{grado}/restaurar', [GradoAcademicoController::class, 'restore'])->name('grados_academicos.restore');
    Route::resource('grados_academicos', GradoAcademicoController::class);

    Route::post('/familias/{familia}/restaurar', [FamiliaController::class, 'restore'])->name('familias.restore');
    Route::resource('familias', FamiliaController::class);

    Route::post('/estudios/{estudio}/restaurar', [EstudioController::class, 'restore'])->name('estudios.restore');
    Route::resource('estudios', EstudioController::class);

    Route::post('/documento_identidades/{documento_identidad}/restaurar', [DocumentoIdentidadController::class, 'restore'])->name('documento_identidades.restore');
    Route::resource('documento_identidades', DocumentoIdentidadController::class);

    Route::post('/dependencias/{dependencia}/restaurar', [DependenciaController::class, 'restore'])->name('dependencias.restore');
    Route::resource('dependencias', DependenciaController::class);

    // Route::post('/ley_ingresos/{ley_ingreso}/restaurar', [LeyIngresosController::class, 'restore'])->name('ley_ingresos.restore');
    Route::post('/registrar-ley-ingresos', [LeyIngresosController::class, 'registrarLeyIngresos'])->name('registrar_ley_ingresos');
    Route::post('/actualizar-ley-ingresos', [LeyIngresosController::class, 'actualizarLeyIngresos'])->name('actualizar_ley_ingresos');

    Route::resource('ley_ingresos', LeyIngresosController::class);
    Route::resource('patrimonio_concept_info_rol', PatrimonioConceptosInformacionRolesController::class);


    Route::post('/cargo_laborales/{cargo_laborale}/restaurar', [CargoLaboralController::class, 'restore'])->name('cargo_laborales.restore');
    Route::resource('cargo_laborales', CargoLaboralController::class);

    Route::post('/archivos/{archivo}/restaurar', [ArchivoController::class, 'restore'])->name('archivos.restore');
    Route::resource('archivos', ArchivoController::class);

    Route::post('/ubigeos/{ubigeo}/restaurar', [UbigeoController::class, 'restore'])->name('ubigeos.restore');
    Route::resource('ubigeos', UbigeoController::class);

    Route::post('/tipo_eventos/{tipo_evento}/restaurar', [TipoEventoController::class, 'restore'])->name('tipo_eventos.restore');
    Route::resource('tipo_eventos', TipoEventoController::class);

    Route::post('/eventos/{evento}/restaurar', [EventoController::class, 'restore'])->name('eventos.restore');
    Route::resource('eventos', EventoController::class);

    Route::post('/tipo_trabajadores/{tipo_trabajadore}/restaurar', [TipoTrabajadorController::class, 'restore'])->name('tipo_trabajadores.restore');
    Route::resource('tipo_trabajadores', TipoTrabajadorController::class);

    Route::post('/condicion_trabajadores/{condicion_trabajadore}/restaurar', [CondicionTrabajadorController::class, 'restore'])->name('condicion_trabajadores.restore');
    Route::resource('condicion_trabajadores', CondicionTrabajadorController::class);

    Route::post('/categoria_trabajadores/{categoria_trabajadore}/restaurar', [CategoriaTrabajadorController::class, 'restore'])->name('categoria_trabajadores.restore');
    Route::resource('categoria_trabajadores', CategoriaTrabajadorController::class);

    //llama a los datos de un determinado estado
    //devuelve el historial de la validacion
    Route::get('/validaciones/{validacion}/historial', [FormularioDataController::class, 'findHistorialByValidacion'])->name('validaciones.historial');
    //devuelve los datos de un determinado formulario info_validacion y ? formulario
    Route::get('/validaciones/info_validacion/{info_validacion}/info', [FormularioDataController::class, 'findInfoByInfoValidacion'])->name('validaciones.info');
    //devuelve a la persona de una validacion
    Route::get('/validaciones/persona/{validacion}', [ValidacionController::class, 'findPersona'])->name('validaciones.persona.validacion');
    //validaciones lista
    Route::get('/validaciones/estado_validacion', [ValidacionController::class, 'paginateValidacion'])->name('validaciones.estado_validacion');
    Route::get('/validaciones/estado_validacion/{validacion}', [ValidacionController::class, 'findOneByEstadoValidacion'])->name('validaciones.estado_validacion.actual');
    Route::put('/validaciones/actualizar_estado/{validacion}', [ValidacionController::class, 'cambiarEstado'])->name('validaciones.cambiar_estado');
    Route::get('/validaciones/{validacion}/{formulario_tipo}/estados', [ValidacionController::class, 'findAllEstadosByInfoValidaciones'])->name('validaciones.info_validaciones.estados');
    //actualizar estado incompleto o completo
    Route::get('/validaciones/info_validacion/{info_validacion}/actualizar', [FormularioDataController::class, 'updateEstadoByInfoValidacion'])->name('validaciones.info_validaciones.estado.update');
    Route::put('/validaciones/info_validacion/{info_validacion}/observar', [FormularioDataController::class, 'updateObservacionByInfoValidacion'])->name('validaciones.info_validaciones.observacion.update');
    //revision validacion Observar Finalizar
    Route::get('/validaciones/{validacion}/{formulario_tipo}/finalizar', [ValidacionController::class, 'finalizar'])->name('validaciones.accion.finalizar');
    Route::get('/validaciones/{validacion}/{formulario_tipo}/observar', [ValidacionController::class, 'observar'])->name('validaciones.accion.observar');
    //llama al archivo vue
    Route::get('/validacion_estados/{validacion_estado}', [ValidacioneController::class, 'index_specific'])->name('validaciones.specific');
    Route::post('/validaciones/{validacione}/restaurar', [ValidacioneController::class, 'restore'])->name('validaciones.restore');
    Route::resource('validaciones', ValidacioneController::class);
    Route::get('/validaciones_finalizar/{validacione}', [ValidacioneController::class, 'finalizar'])->name('validaciones.finalizar');

    Route::get('/historial_validaciones', [HistorialValidacionesController::class, 'index'])->name('historial_validaciones');

    Route::post('/estado_validaciones/{estado_validacione}/restaurar', [EstadoValidacioneController::class, 'restore'])->name('estado_validaciones.restore');
    Route::resource('estado_validaciones', EstadoValidacioneController::class);

    Route::post('/tipo_validaciones/{tipo_validacione}/restaurar', [TipoValidacioneController::class, 'restore'])->name('tipo_validaciones.restore');
    Route::resource('tipo_validaciones', TipoValidacioneController::class);

    Route::post('/users_validaciones_atenciones_store', [UsersValidacionesAtencioneController::class, 'uservalidacionatendionstore'])->name('uservalidacionatendionstore');
    Route::post('/temp_dato_personales/{temp_dato_personales}/restaurar', [TempDatoPersonaleController::class, 'restore'])->name('temp_dato_personales.restore');
    Route::resource('temp_dato_personales', TempDatoPersonaleController::class);

    Route::get('/especificos/{especific}', [TempDatoPersonaleController::class, 'especific'])->name('especific');

    Route::post('/temp_info_direcciones/{temp_info_direccione}/restaurar', [TempInfoDireccioneController::class, 'restore'])->name('temp_info_direcciones.restore');
    Route::resource('temp_info_direcciones', TempInfoDireccioneController::class);

    Route::post('/temp_info_discapacidades/{temp_info_discapacidades}/restaurar', [TempInfoDiscapacidadeController::class, 'restore'])->name('temp_info_discapacidades.restore');
    Route::resource('temp_info_discapacidades', TempInfoDiscapacidadeController::class);

    Route::post('/temp_info_estudios/{temp_info_estudios}/restaurar', [TempInfoEstudioController::class, 'restore'])->name('temp_info_estudios.restore');
    Route::resource('temp_info_estudios', TempInfoEstudioController::class);

    Route::post('/temp_info_familiares/{temp_info_familiares}/restaurar', [TempInfoFamiliareController::class, 'restore'])->name('temp_info_familiares.restore');
    Route::resource('temp_info_familiares', TempInfoFamiliareController::class);

    Route::post('/temp_info_numeros/{temp_info_numeros}/restaurar', [TempInfoNumeroController::class, 'restore'])->name('temp_info_numeros.restore');
    Route::resource('temp_info_numeros', TempInfoNumeroController::class);

    Route::post('/temp_info_vacunas/{temp_info_vacuna}/restaurar', [TempInfoVacunaController::class, 'restore'])->name('temp_info_vacunas.restore');
    Route::resource('temp_info_vacunas', TempInfoVacunaController::class);

    Route::post('/temp_personas/{temp_personas}/restaurar', [TempPersonaController::class, 'restore'])->name('temp_personas.restore');
    Route::resource('temp_personas', TempPersonaController::class);

    Route::post('/temp_documento_identidades/{temp_documento_identidades}/restaurar', [TempDocumentoIdentidadeController::class, 'restore'])->name('temp_documento_identidades.restore');
    Route::resource('temp_documento_identidades', TempDocumentoIdentidadeController::class);

    // IDIOMA TEMPORAL
    Route::post('/temp_info_idiomas/{temp_info_idiomas}/restaurar', [TempInfoIdiomaController::class, 'restore'])->name('temp_info_idiomas.restore');
    Route::resource('temp_info_idiomas', TempInfoIdiomaController::class);
    //Route::put('/observaciones/{info_validacion}', [TabDatosPersonalesController::class, 'cambiar_observacion'])->name('observaciones.cambiar_observacion');


    /*
    * Tabs de Validaciones
    */

    Route::get('/automatizacion_validaciones', [AdminAutomatizacionValidacionController::class, 'index'])->name('automatizacion_validaciones');
    Route::get('/automatizacion_validaciones/{validacion}', [AdminAutomatizacionValidacionController::class, 'show'])->name('automatizacion_validaciones.show');
    Route::post('/automatizacion_validaciones/update/{validacion}', [AdminAutomatizacionValidacionController::class, 'update'])->name('automatizacion_validaciones.update');

    Route::get('/automatizacion_validaciones_global', [AdminAutomatizacionValidacionGlobalController::class, 'index'])->name('automatizacion_validacion_global');
    Route::post('/automatizacion_validaciones_global/update', [AdminAutomatizacionValidacionGlobalController::class, 'update'])->name('automatizacion_validacion_global.update');

    Route::get('/tabs_validaciones/{validacion}', [TabsController::class, 'show_tabs'])->name('tabs_validaciones.show_tabs');
    Route::put('/estados/{info_validacion}', [TabsController::class, 'cambiar_estado'])->name('estados.cambiar_estado');
    Route::post('cambiar_observacion', [TabsController::class, 'cambiar_observacion'])->name('cambiar_observacion');
    Route::get('/finalizar/{info_validacion}', [TabsController::class, 'finalizar'])->name('tabs_validaciones.finalizar');
    Route::get('/observar/{info_validacion}', [TabsController::class, 'observar'])->name('tabs_validaciones.observar');

    Route::get('/tab_datos_ubicaciones/{info_validacion}', [TabDatosUbicacionController::class, 'showTab'])->name('tab_datos_ubicacione.show_tab');
    Route::get('/tab_datos_familiares/{info_validacion}', [TabDatosFamiliaresController::class, 'showTab'])->name('tab_datos_familiares.show_tab');
    Route::get('/tab_datos_personales/{info_validacion}', [TabDatosPersonalesController::class, 'showTab'])->name('tab_datos_personales.show_tab');
    Route::put('/tab_datos_personales/{info_validacion}', [TabDatosPersonalesController::class, 'update'])->name('tab_datos_personales.update');


    Route::get('/tab_datos_vacunaciones/{info_validacion}', [TabDatosVacunacionesController::class, 'showTab'])->name('tab_datos_vacunaciones.show_tab');
    Route::get('/tab_estudios_realizados/{info_validacion}', [TabEstudiosRealizadosController::class, 'showTab'])->name('tab_estudios_realizados.show_tab');
    Route::get('/tab_estudios_academicos_realizados/{info_validacion}', [TabEstudiosAcademicosRealizadosController::class, 'showTab'])->name('tab_estudios_academicos.show_tab');

    Route::get('/tab_anexos/{info_validacion}', [TabAnexosController::class, 'showTab'])->name('tab_anexos.show_tab');

    // Tabs - Validación Documento Identidad
    Route::get('/tab_documentos_identidades/{info_validacion}', [TabDocumentosIdentidadController::class, 'showTab'])->name('tab_documentos_identidades.show_tab');
    Route::put('/tab_documentos_identidades/{info_validacion}', [TabDocumentosIdentidadController::class, 'update'])->name('tab_documentos_identidades.update');
    Route::post('/tab_documentos_identidades/{info_validacion}', [TabDocumentosIdentidadController::class, 'actualizarDocumento'])->name('actualizar_documento_validacion');

    Route::get('/tab_idiomas_discapacidades/{info_validacion}', [TabIdiomasDiscapacidadesController::class, 'showTab'])->name('tab_idiomas_discapacidades.show_tab');

    // Tabs - Curriculum Vitae
    Route::get('/tab_info_cv/{info_validacion}', [TabInfoCvController::class, 'showTab'])->name('tab_curriculum_vitae.show_tab');



    // Emision de Documantos
    Route::post('/emisores/{emisore}/restaurar', [EmisoreController::class, 'restore'])->name('emisores.restore');
    Route::resource('emisores', EmisoreController::class);

    Route::post('/tipo_documento_emisores/{tipo_documento_emisore}/restaurar', [TipoDocumentoEmisoreController::class, 'restore'])->name('tipo_documento_emisores.restore');
    Route::resource('tipo_documento_emisores', TipoDocumentoEmisoreController::class);

    Route::post('/documento_emisores/{documento_emisore}/restaurar', [DocumentoEmisoreController::class, 'restore'])->name('documento_emisores.restore');
    Route::resource('documento_emisores', DocumentoEmisoreController::class);

    Route::post('/user_emisores/{user_emisore}/restaurar', [UserEmisoreController::class, 'restore'])->name('user_emisores.restore');
    Route::resource('user_emisores', UserEmisoreController::class);

    Route::name('rol_informacion_documento_legajo.')->prefix('rol_informacion_documento_legajo')->group(function () {
      Route::post('/ridl_personas/{ridl_persona}/restaurar', [RolInformacionDocumentoLegajoPersonaController::class, 'restore'])->name('ridl_personas.restore');
      Route::resource('ridl_personas', RolInformacionDocumentoLegajoPersonaController::class);

      Route::post('/rol_informacion_documento_legajos/{rol_informacion_documento_legajo}/restaurar', [RolInformacionDocumentoLegajoController::class, 'restore'])->name('rol_informacion_documento_legajos.restore');
      Route::resource('rol_informacion_documento_legajos', RolInformacionDocumentoLegajoController::class);

      Route::post('/informacion_roles/{informacion_role}/restaurar', [InformacionRolController::class, 'restore'])->name('informacion_roles.restore');
      Route::resource('informacion_roles', InformacionRolController::class);

      Route::post('/reconocimientos/{reconocimiento}/restaurar', [ReconocimientoController::class, 'restore'])->name('reconocimientos.restore');
      Route::resource('reconocimientos', ReconocimientoController::class);

      Route::get('/patrimonio_conceptos_informacion_roles/{concepto}', [RolInformacionDocumentoLegajoController::class, 'listarPatrimonioConcepto'])->name('patrimonio_conceptos_informacion_roles.show');
    });

    Route::post('/permissions/{permission}/restaurar', [PermissionController::class, 'restore'])->name('permissions.restore');
    Route::resource('permissions', PermissionController::class);

    Route::post('/usuarios/{usuario}/restaurar', [UsuarioController::class, 'restore'])->name('usuarios.restore');
    Route::resource('usuarios', UsuarioController::class);

    Route::post('/rol_usuarios/{rol_usuario}/restaurar', [RolUsuarioController::class, 'restore'])->name('rol_usuarios.restore');
    Route::resource('rol_usuarios', RolUsuarioController::class);

    Route::post('/roles/{rol}/restaurar', [RolController::class, 'restore'])->name('roles.restore');
    Route::resource('roles', RolController::class);

    Route::get('busqueda/search', [BusquedaController::class, 'search'])->name('busqueda.search');
    Route::resource('busqueda', BusquedaController::class);

    // Reportes

    Route::name('reportes.')->prefix('reportes')->group(function () {
      Route::get('/{formulario_validacion_tipo_id}', [ReporteControllerGeneral::class, 'getCountToAllValidacionesByType'])->name('formulario_validacion_tipo');
    });

    Route::get('/ccreportePersonas', [ReporteControllerGeneral::class, 'getReportePersonas'])->name('ccreportePersonas');

    Route::get('/reportes', [ReporteControllerGeneral::class, 'index'])->name('reportes');

    Route::get('/ccrelacionados', [ReporteControllerGeneral::class, 'getReporteRecursosHumanosRelacionados'])->name('ccrelacionados');

    Route::get('/ccoordinadores', [ReporteControllerGeneral::class, 'getReporteConveniosCoordinadores'])->name('ccoordinadores');

    Route::get('/ccreporteVarones', [ReporteControllerGeneral::class, 'getReporteVarones'])->name('ccreporteVarones');

    Route::get('/ccreporteMujeres', [ReporteControllerGeneral::class, 'getReporteMujeres'])->name('ccreporteMujeres');

    Route::get('/ccreporteCargoLaboral', [ReporteControllerGeneral::class, 'getReporteCargoLaboral'])->name('ccreporteCargoLaboral');

    Route::get('/ccreporteSolteros', [ReporteControllerGeneral::class, 'getReporteSoltero'])->name('ccreporteSolteros');

    Route::get('/ccreporteCasados', [ReporteControllerGeneral::class, 'getReporteCasados'])->name('ccreporteCasados');

    Route::get('/ccreporteGrupoSanguineoB', [ReporteControllerGeneral::class, 'getReporteGrupoSanguineoB'])->name('ccreporteGrupoSanguineoB');

    Route::get('/ccreporteGradosBachiller', [ReporteControllerGeneral::class, 'getReporteGradosBachiller'])->name('ccreporteGradosBachiller');

    Route::get('/ccreporteDependenciaGeneral', [ReporteControllerGeneral::class, 'getReporteDependenciaGeneral'])->name('ccreporteDependenciaGeneral');

    Route::get('/ccreporteGerencialGrupoSanguineo', [ReporteControllerGeneral::class, 'getReporteGerencialGrupoSanguineo'])->name('ccreporteGerencialGrupoSanguineo');

    Route::get('/reportes-general/generalPersona/export', [ReporteControllerGeneral::class, 'exportGeneralPersona'])->name('reportes.exportGeneralPersona');

    Route::get('/reportes-general/generalGrados/export', [ReporteControllerGeneral::class, 'exportGeneralGrados'])->name('reportes.exportGeneralGrados');

    Route::get('/reportes-general/listar-general-persona', [ReporteControllerGeneral::class, 'listarGeneralPersona'])->name('reportes.listarGeneralPersona');

    Route::get('/reportes-general/listar-grado-persona', [ReporteControllerGeneral::class, 'listarGradoPersona'])->name('reportes.listarGradoPersona');

    Route::get('/reportes-general/listar-idioma-persona', [ReporteControllerGeneral::class, 'listarIdiomaPersona'])->name('reportes.listarIdiomaPersona');

    Route::get('/reportes-general/listar-vacuna-persona', [ReporteControllerGeneral::class, 'listarVacunaPersona'])->name('reportes.listarVacunaersona');

    Route::get('/reportes-general/listar-historial-medico-persona', [ReporteControllerGeneral::class, 'listarHistorialMedico'])->name('reportes.listarHistorialMedicoPersona');

    Route::get('/reportes-general/listar-contador-persona', [ReporteControllerGeneral::class, 'listarContadorPersona'])->name('reportes.listarContadorPersona');

    Route::get('/reportes-general/general-contador-personas/export', [ReporteControllerGeneral::class, 'exportPersonaContador'])->name('reportes.generalPersonaContador');

    Route::get('/reportes-general/general-familiar-personas/export', [ReporteControllerGeneral::class, 'exportFamiliarPersonaContador'])->name('reportes.generalFamiliarPersonaContador');

    Route::get('/reportes-general/listar-contador-dependencia-persona', [ReporteControllerGeneral::class, 'listarContadorDependenciaPersona'])->name('reportes.listarContadorDependenciaPersonas');

    Route::get('/reportes-general/listar-dependencia-personas', [ReporteControllerGeneral::class, 'listarDependenciaPersonas'])->name('reportes.listarDependenciaPersonas');

    Route::get('/reportes-general/listar-noregistrados-personas', [ReporteControllerGeneral::class, 'getReporteListarNoRegistrados'])->name('reportes.listarNoRegistradosPersonas');

    Route::get('/reportes-general/listar-carga-familiar', [ReporteControllerGeneral::class, 'getReporteListaCargaFamiliar'])->name('reportes.listaCargaFamiliar');

    Route::get('/reportes-general/listar-nodefinidos-personas', [ReporteControllerGeneral::class, 'getReporteListarNoDefinidos'])->name('reportes.listarNoDefinidosPersonas');

    // REPORTES INICIALES

    Route::get('/reportesv', [ReporteControllerGeneralv::class, 'index'])->name('reportesv');

    Route::get('export-pdf/{persona}', [PDFController::class, 'downloadpdf'])->name('export-pdf');
    Route::get('export-pdf2/{persona}', [PDFController::class, 'downloadpdf2'])->name('export-pdf2');
  });
  Route::group(['middleware' => ['role:Trabajador']], function () {
    Route::name('control.')->prefix('control')->group(function () {
      //Configuracion
      Route::get('/configuracion_control', [ConfiguracionControlController::class, 'show'])->name('configuracion_control.show');
      Route::post('/configuracion_control/actualizar', [ConfiguracionControlController::class, 'update'])->name('configuracion_control.update');
      //Asistencias
      Route::post('/asistencias/{asistencia}/restaurar', [AsistenciaController::class, 'restore'])->name('asistencias.restore');
      Route::resource('asistencias', AsistenciaController::class);
      //Justificaciones
      //NOTE: esta ruta se repite en la linea 782
      /////Route::post('/justificaciones/{juntificacion}/restaurar', [AsistenciaController::class, 'restore'])->name('asistencias.restore');
      Route::post('/justificaciones/{asistencia}/update', [JustificacionController::class, 'update'])->name('justificacion.update');
      Route::resource('justificaciones', JustificacionController::class);
      //Verificacion
      Route::post('/verificaciones/{verificacion}/restaurar', [VerificacionController::class, 'restore'])->name('verificaciones.restore');
      Route::resource('verificaciones', VerificacionController::class);
      //API
      Route::get('/get_numero_documento', [DocumentoIdentidadController::class, 'get_numero_documento'])->name('get_numero_documento');
      Route::get('/informacion_roles/{dni}', [InformacionRolController::class, 'informacion_roles'])->name('informacionroles');
      Route::get('/rol_informacion_documento_legajos/{dni}', [RolInformacionDocumentoLegajoController::class, 'rol_informacion_documento_legajos'])->name('rol_informacion_documento_legajos');
      Route::get('/persona/{dni}', [PersonaController::class, 'get_persona'])->name('get_nombres');
      Route::get('/get_dependencias', [DependenciaController::class, 'get_dependencias'])->name('get_dependencias');
      Route::get('/get_tipos_papeleta', [TipoPapeletaController::class, 'get_tipos_papeleta'])->name('get_tipos_papeleta');
      Route::get('/get_archivo/{id}', [ArchivoController::class, 'get'])->name('get_archivo');
      //Tipos de Papeleta CRUD
      Route::post('/tipos_papeleta/{tipos_papeletum}/restaurar', [TipoPapeletaController::class, 'restore'])->name('tipos_papeleta.restore');
      Route::resource('tipos_papeleta', TipoPapeletaController::class);
      //Biometrico Temp
      Route::post('/biometricos/procesar', [BiometricoTempController::class, 'procesar'])->name('biometricos.procesar');
      Route::post('/biometricos/upload', [BiometricoTempController::class, 'uploadBiometricoTemp'])->name('biometricos.upload');
      Route::post('/biometricos/{biometrico}/restaurar', [BiometricoTempController::class, 'restore'])->name('biometricos.restore');
      Route::get('/biometricos/manual', [BiometricoTempController::class, 'manual'])->name('biometricos.manual');
      Route::resource('biometricos', BiometricoTempController::class);
      //Papeletas de salida
      Route::post('/papeletas/{papeleta}/restaurar', [PapeletaController::class, 'restore'])->name('papeletas.restore');
      Route::post('/papeletas/{papeleta}/guardar_ubicacion', [PapeletaController::class, 'guardarUbicacion'])->name('papeletas.guardar_ubicacion');
      Route::post('/papeletas/{papeleta}/guardar_ubicacion_temporal', [PapeletaController::class, 'guardarUbicacionTemporal'])->name('papeletas.guardar_ubicacion_temporal');
      Route::resource('papeletas', PapeletaController::class);
      //Aceptar Papeletas
      Route::get('/aceptar_papeletas/iniciar', function () {
        return Inertia::render('Control/AceptarPapeletas/Listar');
      })->name('aceptar_papeletas.iniciar');
      Route::get('/aceptar_papeletas', [PapeletaController::class, 'listarPapeletas'])->name('aceptar_papeletas.listar');
      Route::post('/actualizar_papeleta/{papeleta}', [PapeletaController::class, 'actualizarPapeleta'])->name('papeleta.actualizar');
      Route::get('/papeletas_retorno/iniciar', function () {
        return Inertia::render('Control/AceptarPapeletas/PapeletasRetorno');
      })->name('papeletas_retorno.iniciar');
      Route::get('/papeletas_retorno', [PapeletaController::class, 'listarPapeletasRetorno'])->name('papeletas_retorno.listar');
      Route::post('/retorno_papeleta/{papeleta}', [PapeletaController::class, 'retornoPapeleta'])->name('papeleta.retorno');
      Route::get('/papeletas_llegada/iniciar', function () {
        return Inertia::render('Control/AceptarPapeletas/PapeletasLlegada');
      })->name('papeletas_llegada.iniciar');
      Route::get('/papeletas_llegada', [PapeletaController::class, 'listarPapeletasLlegada'])->name('papeletas_llegada.listar');
      Route::post('/papeleta_llegada/{papeleta}', [PapeletaController::class, 'llegadaPapeleta'])->name('papeleta.llegada');
      //Reportes de papeletas
      Route::get('/reportes_papeletas', [PapeletaController::class, 'reportes_papeletas'])->name('reportes_papeletas.iniciar');
      Route::get('/reportes_papeletas_excel', [PapeletaController::class, 'reportes_papeletas_excel'])->name('reportes_papeletas.excel');

      //Reportes de papeletas
      Route::get('/reporte_directivo', [PapeletaController::class, 'reporte_directivo'])->name('reporte_directivo.iniciar');
      Route::get('/reportes_directivo_excel', [PapeletaController::class, 'reporte_directivo_excel'])->name('reportes_directivo.excel');
      Route::get('/get_sub_dependencias', [DependenciaController::class, 'get_sub_dependencias'])->name('get_sub_dependencias');
    });
  });
});

Route::group(['middleware' => ['role:Escalafon|Trabajador']], function () {
  Route::name('control.')->prefix('control')->group(function () {
    //Mis Previas
    Route::get('/previa_vacaciones/iniciar', function () {
      return Inertia::render('Control/MisPrevias/Listar');
    })->name('previa_vacaciones.iniciar');
    Route::resource('previa_vacaciones', PreviaVacacionesController::class);
    Route::get('/contrato_actual', [PreviaVacacionesController::class, 'contratoActual'])->name('previa_vacaciones.contrato_actual');
    //Registro de Previas
    Route::get('/registro_previas/iniciar', function () {
      return Inertia::render('Control/RegistroPrevias/Listar');
    })->name('registro_previas.iniciar');
    Route::get('/registro_previas', [PreviaVacacionesController::class, 'listarPrevias'])->name('registro_previas.listar');
    Route::get('/registro_previas/crear', [PreviaVacacionesController::class, 'crearRegistro'])->name('registro_previas.crear');
    Route::post('/registro_previas', [PreviaVacacionesController::class, 'guardarRegistro'])->name('registro_previas.guardar');
    Route::get('/registro_previas/{previa}', [PreviaVacacionesController::class, 'mostrarRegistro'])->name('registro_previas.mostrar');
    Route::put('/registro_previas/{previa}', [PreviaVacacionesController::class, 'actualizarRegistro'])->name('registro_previas.actualizar');
    //Aceptar Previas
    Route::get('/aceptar_previas/iniciar', function () {
      return Inertia::render('Control/AceptarPrevias/Listar');
    })->name('aceptar_previas.iniciar');
    Route::get('/aceptar_previas', [PreviaVacacionesController::class, 'listarPreviasDependencia'])->name('aceptar_previas.listar');
    // Route::get('/aceptar_previas/{previa}', [PreviaVacacionesController::class, 'mostrarPrevia'])->name('aceptar_previas.mostrar');
    Route::post('/aceptar_previa/{previa}', [PreviaVacacionesController::class, 'aceptarPrevia'])->name('aceptar_previas.aceptar');
    Route::get('/aceptar_previa/exportarExcel', function (Request $request) {
      return Excel::download(new VacacionesExport($request), 'solicitudes.xlsx');
    })->name('aceptar_previas.exportar');
    // Route::post('/observar_previa/{previa}', [PreviaVacacionesController::class, 'observarPrevia'])->name('aceptar_previas.observar');
    // Route::get('/appointments', 'AppointmentController@index');
    // Route::get('/appointments/filter', 'AppointmentController@filter');
    // Route::post('/appointments/new', 'AppointmentController@store');
    // Route::patch('/appointments/{appointment}/edit', 'AppointmentController@update');
    // Route::delete('/appointments/{appointment}', 'AppointmentController@destroy');
    //Mis Previas
    Route::get('/vacaciones/iniciar', function () {
      return Inertia::render('Control/Vacaciones/Listar');
    })->name('vacaciones.iniciar');
    Route::resource('vacaciones', VacacionesController::class);
    // Route::get('/vacaciones/{vacacion}/solicitudes', [VacacionesController::class, 'solicitudes'])->name('vacaciones.solicitudes');
    Route::get('/vacaciones/{vacacion}/filter', [VacacionesController::class, 'listar_solicitudes'])->name('vacaciones.listar_solicitudes');
    Route::get('/vacaciones/{vacacion}/crear', [VacacionesController::class, 'crearSolicitud'])->name('vacaciones.crear_solicitud');
    Route::post('/vacaciones/{vacacion}/guardar', [VacacionesController::class, 'guardarSolicitud'])->name('vacaciones.guardar_solicitud');
    Route::get('/vacaciones/{solicitud}/mostrar', [VacacionesController::class, 'mostrarSolicitud'])->name('vacaciones.mostrar_solicitud');
    Route::put('/vacaciones/{solicitud}/actualizar', [VacacionesController::class, 'actualizarSolicitud'])->name('vacaciones.actualizar_solicitud');
    // Route::get('/contrato_actual', [VacacionesController::class, 'contratoActual'])->name('vacaciones.contrato_actual');
  });
});

//Route::group(['middleware' => ['role:Escalafon|Trabajador']], function () {
//Route::name('emision_documentos.')->prefix('emision_documentos')->group(function () {
//escalafon
//Route::post('/emisor_tipos/{emisor_tipo}/restaurar', [EmisorTipoController::class, 'restore'])->name('roles.restore');
//Route::resource('emisor_tipos', EmisorTipoController::class);
//});
//});

Route::group(['middleware' => ['role:Escalafon|Visitante|Trabajador']], function () {
  Route::name('emision_documentos.')->prefix('emision_documentos')->group(function () {
    Route::get('/user_emisores', [UserEmisoreController::class, 'user_emisores'])->name('user_emisores');
    /*
    * Configuracion
    */
    Route::name('configuracion.')->prefix('configuracion')->group(function () {

      Route::post('/emisor_tipos/{emisor_tipo}/restaurar', [EmisorTipoController::class, 'restore'])->name('emisor_tipos.restore');
      Route::resource('emisor_tipos', EmisorTipoController::class);

      Route::post('/emisor_users/{emisor_user}/restaurar', [EmisorUserController::class, 'restore'])->name('emisor_users.restore');
      Route::resource('emisor_users', EmisorUserController::class);

      Route::post('/tipo_documento_emitidos/{tipo_documento_emitido}/restaurar', [TipoDocumentoEmitidoController::class, 'restore'])->name('tipo_documento_emitidos.restore');
      Route::resource('tipo_documento_emitidos', TipoDocumentoEmitidoController::class);
    });
    /*
    * Emision de Documentos
    */
    Route::name('documentos.')->prefix('documentos')->group(function () {

      Route::post('/documento_demo/{documento_demos}/restaurar', [DocumentoDemoController::class, 'restore'])->name('emisor_tipos.restore');
      Route::resource('documento_demo', DocumentoDemoController::class);
    });
  });
});
