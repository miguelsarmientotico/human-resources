<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmisorUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('emisor_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id')->comment('Identificador de la rol informacion documento legajos');
            $table->unsignedInteger('emisor_tipo_id')->comment('Identificador de la rol informacion documento legajos');
            $table->timestamps();
            $table->softDeletes();            
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade');
            $table->foreign('emisor_tipo_id')->references('id')->on('emisor_tipos')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emisor_users');
    }
}
