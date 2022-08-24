<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeRelationToPreviaVacacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('previa_vacaciones', function (Blueprint $table) {
            $table->dropForeign('previa_vacaciones_rol_informacion_documento_legajo_id_foreign');
            $table->dropColumn('rol_informacion_documento_legajo_id');
            $table->unsignedInteger('vacaciones_id')->after('user_id')->comment('Identificador de vacaciones');
            $table->foreign('vacaciones_id')->references('id')->on('vacaciones')->onUpdate('cascade');
            $table->dropColumn('estado');
            $table->dropColumn('observacion');
            $table->unsignedTinyInteger('num_sabados')->after('vacaciones_id')->default(0)->comment("número de sábados que contiene la solicitud");
            $table->unsignedTinyInteger('num_domingos')->after('num_sabados')->default(0)->comment("número de domingos que contiene la solicitud");
        });
        Schema::table('vacaciones', function (Blueprint $table) {
            $table->date('fecha_inicio')->change();
            $table->date('fecha_fin')->change();
            $table->unsignedTinyInteger('num_sabados')->after('dias_acumulados')->default(0)->comment("número de sábados que contienen las vacaciones");
            $table->unsignedTinyInteger('num_domingos')->after('num_sabados')->default(0)->comment("número de domingos que contienen las vacaciones");
            $table->enum('estado', ['Pendiente', 'Aceptado', 'Observado'])->after('num_domingos')->nullable()->comment("Estado de las vacaciones: Pendiente, Aceptado, Observado");
            $table->text('observacion')->after('estado')->nullable()->comment('Observación de las vacaciones');
            $table->unsignedInteger('user_id')->after('observacion')->nullable()->comment('Identificador del usuario que acepto las vacaciones');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vacaciones', function (Blueprint $table) {
            $table->dropColumn('user_id');
            $table->dropColumn('observacion');
            $table->dropColumn('estado');
            $table->dropColumn('num_domingos');
            $table->dropColumn('num_sabados');
            $table->timestamp('fecha_inicio')->change();
            $table->timestamp('fecha_fin')->change();
        });
        Schema::table('previa_vacaciones', function (Blueprint $table) {
            $table->dropColumn('num_domingos');
            $table->dropColumn('num_sabados');
            $table->text('observacion')->after('fecha_fin')->nullable()->comment('Observación de la previa');
            $table->enum('estado', ['Pendiente', 'Aceptado', 'Observado'])->after('observacion')->nullable()->comment("Estado de la previa: Pendiente, Aceptado, Observado");
            $table->dropForeign('previa_vacaciones_vacaciones_id_foreign');
            $table->dropColumn('vacaciones_id');
            $table->unsignedTinyInteger('rol_informacion_documento_legajo_id')->after('user_id')->comment('Identificador del RolInformacionDocumentoLegajos');
            $table->foreign('rol_informacion_documento_legajo_id')->references('id')->on('rol_informacion_documento_legajos')->onUpdate('cascade');
        });
    }
}
