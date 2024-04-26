<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCodeToPapeletaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('papeleta', function (Blueprint $table) {
            $table->unsignedBigInteger('correlativo')->default(0)->comment('Correlativo de las papeletas');
        });
        \DB::statement("UPDATE papeleta SET correlativo = id");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('papeleta', function (Blueprint $table) {
            $table->dropColumn('correlativo');
        });
    }
}
