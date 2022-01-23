<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     * php artisan migrate --path=/database/migrations/2014_10_12_000000_create_users_table.php
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id()->comment('Identificador del registro');
            /*$table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->foreignId('current_team_id')->nullable();
            $table->text('profile_photo_path')->nullable();
            $table->timestamps();*/
            $table->string('firstname', 100)->comment('Nombres');
            $table->string('fathername', 45)->comment('Apellido Paterno');
            $table->string('mothername', 45)->comment('Apellido Materno');
            $table->string('google_id', 199)->nullable();
            //$table->string('email')->unique();
            $table->string('email');
            $table->unsignedTinyInteger('docu_tipo_id')->comment('Identificador del tipo de documento de identidad');
            $table->string('ndoc', 15)->comment('Número del documento de identidad');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['id','docu_tipo_id', 'ndoc']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
