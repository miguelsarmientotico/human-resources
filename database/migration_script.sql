-- REINICIAR SECUENCIA DE ID
SELECT setval('procesos_id_seq', COALESCE((SELECT MAX(id)+1 FROM procesos), 1), false);

-- TRIGGER PARA EL CAMBIO DE CARRERA
CREATE TRIGGER cambiar_carrera
BEFORE UPDATE OF fecha_cambio ON cambio_carreras
FOR EACH ROW
WHEN (NEW.fecha_cambio IS NOT NULL AND OLD.fecha_cambio IS NULL)
EXECUTE PROCEDURE realizar_cambio_carrera();

CREATE OR REPLACE FUNCTION realizar_cambio_carrera()
  RETURNS TRIGGER 
  LANGUAGE PLPGSQL
  AS
$$
DECLARE 
   recibo recibos%ROWTYPE;
   inscripcion inscripciones%ROWTYPE;
BEGIN
    SELECT * INTO recibo from recibos where id = NEW.recibo_id;
    SELECT * INTO inscripcion FROM inscripciones where id = NEW.inscripcion_id;

    IF (inscripcion.estado != '3') OR (recibo.fecha_pagado is null) THEN
          RAISE EXCEPTION 'El estado de inscripcion es diferente de 3 o no ha pagado su recibo aun';
    END IF;
    
    UPDATE inscripciones SET nues = NEW.nues_nueva, numesp = NEW.espe_nueva, instrumento_id = NEW.inst_nuevo WHERE id = NEW.inscripcion_id;
    -- Falta configurar el cambio del aula cuando son de diferentes areas
	
    RETURN NEW;
END;
$$;


-- TRIGGER DISTRIBUCION DE ATENCIONES 22/01/12
-- 1.- SI EL PROCESO ES EXTRAORDINARIO => SELECCIONA UN OPERADOR QUE ESTE ATENDIENDO EN EL TIPO DE EXTRAORDINARIO ALEATORIAMENTE
-- 2.- SI NO ES UN PROCESO EXTRAORDINARIO O NO ENCONTRO UN OPERADOR EN EL PUNTO 1 => SELECCIONA UN OPERADOR QUE ATIENDA EN ESTE PROCESO, CON EL MENOR NUMERO DE ATENCIONES, PARA CUALQUIER TIPO DE EXTRAORDINARIO (NULL)
-- 3.- SI NO ENCUENTRA UN OPERADOR ENTONCES LANZA UN ERROR
-- 4.- INSERTAR LA NUEVA ATENCION CON EL OPERADOR
-- 5.- ACTUALIZA EL NUMERO POR ATENDER DEL OPERADOR EN EL PROCESO EXTRAORDINARIO Y MODALIDAD
-- 6.- ACTUALIZA EL NUMERO TOTAL DE ATENCIONES DEL OPERADOR EN EL PROCESO UNICAMENTE
CREATE OR REPLACE FUNCTION distribuirregistros() RETURNS TRIGGER AS $$
DECLARE
	id_inscripcion INTEGER := NEW.id;
	id_operador distribucion_atenciones.operador_id%type;
BEGIN
    IF NEW.tipo_extraordinario_id IS NOT NULL THEN 
        SELECT operador_id FROM distribucion_atenciones INTO id_operador WHERE proceso_fase_id = NEW.proceso_fase_id and tipo_extraordinario_id = NEW.tipo_extraordinario_id and atendiendo = true ORDER BY random() LIMIT 1;
    END IF;

    IF NEW.tipo_extraordinario_id is NULL OR (id_operador is NULL) THEN
        SELECT operador_id FROM distribucion_atenciones INTO id_operador WHERE
					total = (SELECT MIN(total) FROM distribucion_atenciones WHERE proceso_fase_id = NEW.proceso_fase_id AND tipo_extraordinario_id is null and atendiendo = true) AND proceso_fase_id = NEW.proceso_fase_id AND tipo_extraordinario_id is NULL AND atendiendo = true LIMIT 1;

        IF id_operador IS NULL THEN
            raise notice 'La inscripcion % no se pudo asignar a un operador ya que no hay un candidato en distribucion_atenciones', NEW.id;
        END IF;
    END IF;

	INSERT INTO atenciones (inscripcion_id, operador_id, fecha_asignado, estado, envio) VALUES (id_inscripcion, id_operador, NOW(), 1, 1);
    UPDATE distribucion_atenciones SET total = total + 1, last_assigned_at = NOW() WHERE proceso_fase_id = NEW.proceso_fase_id and operador_id = id_operador;
	RETURN NULL;
END
$$ LANGUAGE PLPGSQL;

-- TEST trigger
INSERT INTO inscripciones(postulante_id, proceso_fase_id, tipo_extraordinario_id, codigo_web, nues, created_at) VALUES (6119,94,'B','E90388',475,now());
