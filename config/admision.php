<?php

return [
    // codigo concepto para recibos
    'inscripcion_id' => 1,
    'pension1_id' => 2,
    'pension2_id' => 3,
    'pension3_id' => 4,
    'suficiencia_id' => 5,
    'reintegro_id' => 6,
    'concepto_cambio_id' => 7,
    'ceprunsa_examen_extraordinario_id' => 8, //sepreunsito
    'tralados_externos_id' => 8, //esto sirve?

    'proceso'=>[
        'extraordinario'=>3
    ],
    
    // ids tipo extraordinarios => 'tipo postulante' en concepto monto
    'tipo_extraordinario'=>[
        'Primeros_Puestos'=> '2',
        'Titulados_y_Graduados'=> '3',
        'Traslados_Internos'=> '4',
        'Traslados_Externos'=> '5',
        'Deportistas_Calificados'=> '7',
        'Convenio_Andres_Bello_(Continuar_estudios_univ.)'=> 'A',
        'Convenio_Andres_Bello_(Iniciar_estudios_univ.)'=> 'B',
        'Discapacitados'=> 'D',
        'Bachillerato_Internacional'=> 'I',
        'Victimas_de_Violencia'=> 'V'
    ],

    'estado_inscripcion'=>[
        'pre_inscrito'=>'1',
        'inscrito'=>'3',
        'pre_inscrito_aceptado'=>'5',
        'no_ingresante'=>'6',
        'ingresante'=>'7',
        'reasignacion'=>'8',
        // 1 preinscrito(defecto) |
        // 2 cuando paga en el banco |
        // 3 completamente inscrito, ceprunsa -> tiene que seleccionar aula |
        // 4 anulado |
        // 5 Preinscripción aceptada |
        // 6 no ingresante |
        // 7 ingresante |
        // 8 reasignacion
        // 9 descarga de carnet
    ],
    'estado_atencion'=>[
        // 1 expediente recibido
        // 2 observado
        // 3 revisado, aceptado por operador
    ]
];