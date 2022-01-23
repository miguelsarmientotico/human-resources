<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DistribuirRegistrosTrigger extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /* DB::unprepared("
        CREATE TRIGGER tr_Repartir_Inscripciones AFTER INSERT ON inscripciones FOR EACH ROW
            BEGIN
                DECLARE id_inscripcion INT;
                DECLARE id_operador INT;

                SET id_inscripcion = NEW.id;
                SET id_operador = (SELECT operador_id FROM distribucion_atenciones WHERE
                total = (SELECT MIN(total) FROM distribucion_atenciones WHERE proceso_fase_id = NEW.proceso_fase_id) LIMIT 1);

                INSERT INTO atenciones (inscripcion_id, operador_id, fecha_asignado, estado, envio) VALUES (id_inscripcion, id_operador, NOW(), 1, 1);
                UPDATE distribucion_atenciones SET por_atender = por_atender + 1, total = total + 1, last_assigned_at = NOW() WHERE operador_id = id_operador;
            END
        "); */
        /* DB::unprepared("
        CREATE TRIGGER tr_Repartir_Inscripciones AFTER INSERT ON inscripciones FOR EACH ROW
            BEGIN
                DECLARE id_inscripcion INT;
                DECLARE id_operador INT;

                SET id_inscripcion = NEW.id;
                SET id_operador = (SELECT operador_id FROM distribucion_atenciones WHERE
                total = (SELECT MIN(total) FROM distribucion_atenciones WHERE proceso_fase_id = NEW.proceso_fase_id) LIMIT 1);

                INSERT INTO atenciones (inscripcion_id, operador_id, fecha_asignado, estado, envio) VALUES (id_inscripcion, id_operador, NOW(), 1, 1);
                UPDATE distribucion_atenciones SET por_atender = por_atender + 1, total = total + 1, last_assigned_at = NOW() WHERE operador_id = id_operador;
            END
        "); */

        DB::unprepared("
        CREATE OR REPLACE FUNCTION distribuirRegistros() RETURNS trigger AS \$emp_stamp$
            DECLARE
                id_inscripcion INTEGER := NEW.id;
                id_operador INTEGER := (SELECT operador_id FROM distribucion_atenciones WHERE
                total = (SELECT MIN(total) FROM distribucion_atenciones WHERE proceso_fase_id = NEW.proceso_fase_id) AND atendiendo = true AND proceso_fase_id = NEW.proceso_fase_id LIMIT 1);
            BEGIN
                INSERT INTO atenciones (inscripcion_id, operador_id, fecha_asignado, estado, envio) VALUES (id_inscripcion, id_operador, NOW(), 1, 1);
                UPDATE distribucion_atenciones SET por_atender = por_atender + 1, total = total + 1, last_assigned_at = NOW() WHERE operador_id = id_operador;
                RETURN NULL;
            END
        \$emp_stamp$ LANGUAGE plpgsql;
        
        CREATE TRIGGER tr_Repartir_Inscripciones AFTER INSERT ON inscripciones FOR EACH ROW
        EXECUTE PROCEDURE distribuirRegistros();
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('
            DROP TRIGGER `tr_Repartir_Inscripciones`;
            DROP FUNCTION IF EXISTS distribuirregistros;
        
        ');
    }
}
