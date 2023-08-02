<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtroSnpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('otro_snps', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('ingreso_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('ingreso_id')->references('id')->on('otro_snp_ingresos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('otro_snps');
    }
}
