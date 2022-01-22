<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateTriggerDeleteUserCopias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::unprepared("CREATE OR REPLACE FUNCTION funcion_copy() RETURNS trigger AS $$
        DECLARE
            dni VARCHAR := new.ndoc;
        BEGIN

            DELETE FROM users WHERE users.ndoc = dni AND users.email_verified_at IS NULL;
            RETURN NULL;
        END
    $$ LANGUAGE plpgsql;
    
    CREATE TRIGGER delete_user_copys AFTER UPDATE OF email_verified_at
    ON public.users 
    FOR EACH ROW
    EXECUTE PROCEDURE funcion_copy();");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trigger_delete_user_copias');
    }
}
