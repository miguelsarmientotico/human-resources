<?php

use App\Models\Postulante;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreatePostulantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('postulantes', function (Blueprint $table) {
            $table->increments('id')->comment('Identificador del registro');
            $table->unsignedBigInteger('user_id')->unique()->comment('Identificador del usuario');    // 1-1
            $table->date('fnac')->comment('Fecha de nacimiento');
            // Observacion: $table->unsignedSmallInteger('ubig_naci_id')->comment('Identificador del ubigeo de nacimiento');
            $table->char('ubig_naci_id', 6)->comment('Identificador del ubigeo de nacimiento');
            $table->enum('sexo', ['M', 'F'])->comment('sexo del postulante');
            // Observacion: $table->unsignedSmallInteger('ubig_dire_id')->comment('Identificador del ubigeo de direccion actual');
            $table->char('ubig_dire_id', 6)->comment('Identificador del ubigeo de direccion actual');
            $table->string('direccion', 60)->comment('Direccion actual');
            $table->string('telefono', 15)->comment('Teléfono actual');
            $table->string('telefono_emergencia', 15)->nullable()->comment('Teléfono de emergencia');
            $table->char('colegio_id',4)->nullable()->comment('Identificador del colegio');       // FROM INTEGER TO CHAR
            $table->year('ano_egre')->nullable()->comment('Año  de egreso del colegio');
            $table->unsignedTinyInteger('universidad_id')->nullable()->comment('Identificador de la universidad');
            $table->timestamps();
            $table->boolean('postulante_nuevo');
            $table->boolean('insc')->default(false);
            $table->boolean('siac')->default(false);
            $table->string('colegio_ext')->nullable()->comment('Es colegio extranjero?');
            $table->unsignedSmallInteger('cuenta_id')->nullable(); // debe ser not null

            $table->foreign('ubig_naci_id')->references('ubigeo')->on('ubigeos');
            $table->foreign('ubig_dire_id')->references('ubigeo')->on('ubigeos');
            $table->foreign('colegio_id')->references('codigo')->on('colegios');
            $table->foreign('universidad_id')->references('id')->on('universidades');
            $table->foreign('user_id')->references('id')->on('users');

            $table->index(['ano_egre', 'colegio_id']);
        });

        /* $data = \DB::connection('mysql3')->table('postulante')
        ->select('post_appa as fathername',
        'post_apma as mothername',
        'post_nomb as firstname',
        //'post_fnac as fnac',
        //'ubig_naci as ubig_naci_id',
        //'post_sexo as sexo',
        'doti_id as docu_tipo_id',
        'post_ndoc as ndoc',
        //'ubig_dire as ubig_dire_id',
        //'post_dire as direccion',
        //'post_tele as telefono',
        'post_mail as email',
        //'cole_id as colegio_id',
        //'post_ano_egre as ano_egre',
        //'univ_id as universidad_id'
        )->limit(5)->get()->toArray();

        $data = array_map(function ($value) {
            $value->password = bcrypt('12345678');
            $value->email_verified_at = '2021-09-06 16:01:16';
            return (array)$value;
        }, $data);

        $result = User::insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migracion de docu_tipos");
        }
        
        $data = \DB::connection('mysql3')->table('postulante')
        ->select(//'post_appa as fathername',
        //'post_apma as mothername',
        //'post_nomb as firstname',
        'post_fnac as fnac',
        'ubig_naci as ubig_naci_id',
        'post_sexo as sexo',
        //'doti_id as docu_tipo_id',
        'post_ndoc as ndoc',
        //'ubig_dire as ubig_dire_id',
        DB::raw("CASE WHEN ubig_dire = '' THEN '040101' ELSE ubig_dire END as ubig_dire_id"),
        'post_dire as direccion',
        'post_tele as telefono',
        //'post_mail as email',
        'cole_id as colegio_id',
        'post_ano_egre as ano_egre',
        //'univ_id as universidad_id'
        )->limit(5)->get()->toArray();

        $data = array_map(function ($value) {
            $value->user_id = DB::table('users')->select('id')->where('ndoc', $value->ndoc)->first()->id;
            unset($value->ndoc);
            return (array)$value;
        }, $data);

        $result = Postulante::insert($data);
        
        if (!$result) {
            dd("No se pudo completar la migracion de docu_tipos");
        } */

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('postulantes');
    }
}
