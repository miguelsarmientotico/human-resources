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
use App\Http\Controllers\SupervisionController;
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
Route::name('escalafon.')->prefix('escalafon')->group(function () {
    Route::post('/legajos/{legajo}/restaurar', [TipoConvenioController::class, 'restore'])->name('legajos.restore');
    Route::resource('legajos', LegajoController::class);
});


Route::get('/google', [LoginWithGoogleController::class, 'redirectToGoogle'])->name('google');
Route::get('/google/callback', [LoginWithGoogleController::class, 'handleGoogleCallback']);

