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
use App\Http\Controllers\RolesController;
use App\Http\Controllers\PermisosController;
use App\Http\Controllers\UsuariosRolesController;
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
  Route::get('/usuarios/nuevo', [UsuariosController::class, 'create'])->name('usuarios.nuevo');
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
  Route::post('/legajos/{legajo}/restaurar', [DatosPersonalController::class, 'restore'])->name('legajos.restore');
  Route::resource('legajos', DatosPersonalController::class);
});
