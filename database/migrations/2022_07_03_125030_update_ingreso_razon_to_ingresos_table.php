<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateIngresoRazonToIngresosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement("ALTER TABLE ingresos ALTER COLUMN informacion_rol_id DROP NOT NULL");
        Schema::table('ingresos', function (Blueprint $table) {
            $table->dropColumn('tipo_ingreso_id');
            $table->decimal('razon', 8, 2)->nullable()->comment("razon en caso no exista monto");
            $table->unsignedTinyInteger('ley_ingreso_id')->nullable()->comment('ley ingreso');
            $table->unsignedTinyInteger('tipo_movimiento_id')->nullable()->comment('tipo de movimiento');
            $table->foreign('tipo_movimiento_id')->references('id')->on('tipo_movimientos')->onUpdate('cascade');
            $table->foreign('ley_ingreso_id')->nullable()->references('id')->on('ley_ingresos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ingresos', function (Blueprint $table) {
            //
        });
    }
}
