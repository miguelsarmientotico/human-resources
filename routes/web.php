<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\LoginWithGoogleController;
use App\Http\Controllers\LegajoController;
use App\Http\Controllers\UnavaibleController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\SupervisionController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\PermisosController;
use App\Http\Controllers\UsuariosRolesController;
use App\Http\Controllers\CargoLaboralesController;
use App\Http\Controllers\EstudiosController;
use App\Http\Controllers\HistorialesController;
use App\Http\Controllers\ArchivosController;
use App\Http\Controllers\DependenciasController;;
use App\Http\Controllers\GradosController;
use App\Http\Controllers\MimesController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\TipoDocumentoArchivosController;
use App\Http\Controllers\TipoDocumentoLegajosController;
use App\Http\Controllers\TipoInstitucionesController;
use App\Http\Controllers\TipoPeriodosController;
use App\Http\Controllers\UbigeosController;
use App\Http\Controllers\DatosPersonalController;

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
  return redirect('/acceso-admin');
});

Route::get('/acceso-admin', function () {
  return Inertia::render('Auth/LoginAdmin');
})->name('admin.login');

Route::name('admin.')->prefix('admin')->group(function () {
  Route::get('/dashboard', [LinkController::class, 'showDashboard'])->withoutMiddleware(['admin'])->name('dashboard');
  Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios');
  Route::get('/usuarios/nuevo', [UsuariosController::class, 'create'])->name('udmionsuarios.nuevo');
  Route::get('/usuarios/modificar', [UsuariosController::class, 'create'])->name('usuarios.show');

  Route::post('/roles/{rol}/restaurar', [RolesController::class, 'restore'])->name('roles.restore');
  Route::resource('roles', RolesController::class);
  Route::post('/permisos/{permiso}/restaurar', [PermisosController::class, 'restore'])->name('permisos.restore');
  Route::resource('permisos', PermisosController::class);
  Route::post('/usuariosroles/{usuariosroles}/restaurar', [UsuariosRolesController::class, 'restore'])->name('usuariosroles.restore');
  Route::resource('usuariosroles', UsuariosRolesController::class);
});


Route::get('/google', [LoginWithGoogleController::class, 'redirectToGoogle'])->name('google');;
Route::get('/google/callback', [LoginWithGoogleController::class, 'handleGoogleCallback']);

Route::get('/testing_send_email', [EmailController::class, 'SendTestEmail'])->name('SendTestEmail');
Route::get('/usuarios/get_email',  [UsuarioController::class, 'get_user_email'])->name('usuarios.get_email');

Route::get('refreshtokens', [UsuarioController::class, 'refreshCsrfToken']);


Route::post('import/ingresantes-data', [ImportExcelController::class, 'importIngresantes'])->name('import_ingresantes');

Route::name('escalafon.')->prefix('escalafon')->group(function () {

  Route::post('/legajos/{legajo}/restaurar', [LegajoController::class, 'restore'])->name('legajos.restore');
  Route::resource('legajos', LegajoController::class);

  Route::post('/cargolaborales/{cargolaboral}/restaurar', [CargoLaboralesController::class, 'restore'])->name('cargolaborales.restore');
  Route::resource('cargolaborales', CargoLaboralesController::class);

  Route::post('/estudios/{estudio}/restaurar', [EstudiosController::class, 'restore'])->name('estudios.restore');
  Route::resource('estudios', EstudiosController::class);

  Route::post('/historiales/{historial}/restaurar', [HistorialesController::class, 'restore'])->name('historiales.restore');
  Route::resource('historiales', HistorialesController::class);

  Route::post('/archivos/{archivo}/restaurar', [ArchivosController::class, 'restore'])->name('archivos.restore');
  Route::resource('archivos', ArchivosController::class);

  Route::post('/legajos/{legajo}/restaurar', [DatosPersonalController::class, 'restore'])->name('legajos.restore');
  Route::resource('legajos', DatosPersonalController::class);
});


Route::name('general.')->prefix('general')->group(function () {

  Route::post('/dependencias/{dependencia}/restaurar', [DependenciasController::class, 'restore'])->name('dependencias.restore');
  Route::resource('dependencias', DependenciasController::class);

  Route::post('/grados/{grado}/restaurar', [GradosController::class, 'restore'])->name('grados.restore');
  Route::resource('grados', GradosController::class);

  Route::post('/mimes/{mime}/restaurar', [MimesController::class, 'restore'])->name('mimes.restore');
  Route::resource('mimes', MimesController::class);

  Route::post('/roles/{rol}/restaurar', [RolesController::class, 'restore'])->name('roles.restore');
  Route::resource('roles', RolesController::class);

  Route::post('/tipodocumentoarchivos/{tipodocumentoarchivo}/restaurar', [TipoDocumentoArchivosController::class, 'restore'])->name('tipodocumentoarchivos.restore');
  Route::resource('tipodocumentoarchivos', TipoDocumentoArchivosController::class);

  Route::post('/tipodocumentolegajos/{tipodocumentolegajo}/tipodocumentolegajos', [TipoDocumentoLegajosController::class, 'restore'])->name('tipodocumentolegajos.restore');
  Route::resource('tipodocumentolegajos', TipoDocumentoLegajosController::class);
  
  Route::post('/tipoinstituciones/{tipoinstitucion}/restaurar', [TipoInstitucionesController::class, 'restore'])->name('tipoinstituciones.restore');
  Route::resource('tipoinstituciones', TipoInstitucionesController::class);

  Route::post('/tipoperiodos/{tipoperiodo}/restaurar', [TipoPeriodosController::class, 'restore'])->name('tipoperiodos.restore');
  Route::resource('tipoperiodos', TipoPeriodosController::class);

  Route::post('/ubigeos/{ubigeo}/restaurar', [UbigeosController::class, 'restore'])->name('ubigeos.restore');
  Route::resource('ubigeos', UbigeosController::class);

});


