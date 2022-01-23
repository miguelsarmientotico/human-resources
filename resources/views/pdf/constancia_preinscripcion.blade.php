<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">    
        <title>CONSTANCIA DE PRE-INSCRIPCIÓN</title>
    </head>
    <body>
    <div style="padding: 10px; float: left; width: 45%; text-align: justify;">
        <div class="card-container" style="border-color: black">
            <table>
                <tr>
                    <img src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/sisadmision_morado_transparente.png" height="100">
                </tr>
            </table>
            <div>
                <h4>CONCURSO DE ADMISIÓN 2022</h4>
                <h4>PROCESO {{ $proceso_fase->nombre }} </h4>
                @if ($proceso_fase->proceso->id == 3)
                    <h4>SUBMODALIDAD: {{ $inscripcion->tipo_extraordinario->descripcion }} </h4>
                @endif
                
                <table class="default">
                    <tr>
                        <th>Nombres y apellidos:</th>
                        <td>{{ $user->firstname }} {{ $user->fathername }} {{ $user->mothername }}</td>
                    </tr>
                    <tr>
                        <th>Documento de identidad:</th>
                        <td>{{ $documento }}: {{ $user->ndoc }}</td>
                    </tr>
                @if ($proceso_fase->proceso->id == 3 && $inscripcion->tipo_extraordinario_id == 5)
                    <tr>
                        <th>Universidad de procedencia:</th>
                        <td>{{ $postulante->universidad->nombre }}</td>
                    </tr>
                @else
                    <tr>
                        <th>Centro educativo de procedencia:</th>
                        <td>{{ $colegio }} <h6> {{ $colegio_lugar }} </h6> </td>
                    </tr>
                    <tr>
                        <th>Año egreso:</th>
                        <td>{{ $postulante->ano_egre }}</td>
                    </tr>
                @endif
                    <tr>
                        <th>Escuela profesional:</th>
                        <td> {{ $escuela }} </td>
                    </tr>
                </table>
                
                <hr style="width:80%; color:#3e0b16;">
            
                <div class="skills">
                    <ul>
                        <li>Código Web: {{$inscripcion->codigo_web}} </li>
                    </ul>
                    <ul>
                        <li>Monto: S/. {{$monto_pagar}} </li>
                    </ul>
                    <ul>
                        <li>Fecha preinscripción: {{$inscripcion->created_at}} </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div style="padding: 10px; float: right; width: 45%; text-align: justify;">
        
        <h2>INSTRUCCIONES PARA EL PAGO</h2>
        
        <ol type="I" start="1"> 
            <li> Realizar el pago por medio de una <b>Agencia BCP, Agente BCP, APP movil o APP web BCP</b>, a partir del día siguiente de obtener su constancia (desde las 10:30 horas) </li>
            <li> Deberá proporcionar los siguientes datos:
                <ol type="1">
                    <li> Nombre de cuenta: <b> "UNSA VIRTUAL" </b> <br>
                        (Ventanilla de Agencia) ó <br>
                        Código de cuenta: <b> 02854 </b> (Agentes BCP) </li>
                    <li> Su Código Bancario (Código Web de constancia de preinscripción) </li>
                </ol> 
            </li>
            <li>Cualquier pago a otras cuentas, no será válido para su inscripción.</li>
            @if ($proceso_fase->proceso->id == 2)
            <li>A partir del día hábil siguiente de efectuar el pago, ingresar al módulo "CONFIRMACIÓN DE INSCRIPCIÓN",
                en la página web donde descargó esta constancia. En caso de no realizar este paso: </br>
                <b> Ud. NO ESTARÁ INSCRITO AL PROCESO DE ADMISIÓN, por consiguiente no podrá
                realizar sus clases. </b></li>
            <li>Si Ud. requiere pagar los derechos de este proceso en un pago único, podrá realizarlo, brindando
                el mismo código web y seleccionando todas sus cuotas pendientes.</li>
            @endif
            <!-- <li> A partir del día hábil siguiente de efectuar el pago, ingresar al sistema SisAdmision para la "CONFIRMACIÓN DE INSCRIPCIÓN".  -->
            <!-- En caso de no realizar este paso: <b> Ud. NO ESTARÁ INSCRITO AL PROCESO DE ADMISIÓN, por consiguiente no podrá realizar su e. </b> </li> -->
            <!-- <li> Si Ud. requiere pagar los derechos de este proceso en un pago único, podrá realizarlo, brindando el mismo código web y seleccionando todas sus cuotas pendientes. </li> -->
        </ol>
        @if ($proceso_fase->proceso->id == 2)
            <table class="custom_class">
                <tr>
                    <th>N°</th>
                    <th>Concepto de pago</th>
                    <th>Monto</th>
                </tr>
                <?php
                    $i=1;
                    foreach ($recibos as $r)
                    {
                        echo'<tr>
                            <td scope="row">'.$i.'</td>';
                                if ($r->tipo_pag == 'I')
                                    echo'<td>Inscripción</td>';
                                elseif ($r->tipo_pag == 'P1')
                                    echo'<td>Pensión 1</td>';
                                elseif ($r->tipo_pag == 'P2')
                                    echo'<td>Pensión 2</td>';
                                elseif ($r->tipo_pag == 'P3')
                                    echo'<td>Pensión 3</td>';
                                elseif ($r->tipo_pag == 'R')
                                    echo'<td>Reintegro</td>';
                                elseif ($r->tipo_pag == 'C')
                                    echo'<td>Cambio Carrera</td>';
                        echo'
                            <td scope="row">'.$r->monto_total.'</td>
                        </tr>';
                    $i++;
                    }
                ?>
        </table>
        @endif

        @if ($proceso_fase->proceso->id == 3)
            <table class="custom_class">
                <tr>
                    <th>N°</th>
                    <th>Concepto de pago</th>
                    <th>Monto</th>
                </tr>
                <?php
                    $i=1;
                    foreach ($recibos as $r)
                    {
                        echo'<tr>
                            <td scope="row">'.$i.'</td>';
                                if ($r->tipo_pag == 'I')
                                    echo'<td>Inscripción</td>';
                                elseif ($r->tipo_pag == 'PE')
                                    echo'<td>Pensión Ceprunsa Extraordinario</td>';
                        echo'
                            <td scope="row">'.$r->monto_total.'</td>
                        </tr>';
                    $i++;
                    }
                ?>
        </table>
        @endif
    </div>
    </body>
</html>
<style>
    div.input-block h1 {
        font-size: 1rem;
        color: #495055;
        width: 350px;
        padding: 10px 10px;
        border-radius: 1rem;
        border: 2px solid #D9D9D9;
        outline: none;
    }

    div.input-block span.placeholder {
        position: absolute;
        margin: 17px 0;
        padding: 0 4px;
        color: #6c757d;
        display: flex;
        align-items: center;
        font-size: 1.6rem;
        top: 0;
        left: 17px;
        transition: all 0.2s;
        transform: scale(0.8) translateY(-30px);
        background: #fff;
        pointer-events: none;
    }

        @page {  

            margin: 40;
            margin-bottom: 0;
            padding:0;
            background-color: #ffffff;
        }
        * {
            box-sizing: border-box;
        }

        body {

            font-family: arial;
            
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            border-color: #000000;
            min-height: 400vh;
            margin: 0;
        }

        h1 {
            margin: 20px 0;
        }

        h2 {
            margin: 20px 0;
        }

        h3 {
            margin: 20px 0;
        }

        h6 {
            margin: 5px 0;
            text-transform: uppercase;
        }

        h4 {
            margin: 20px 0;
            margin-bottom:10px 0;
            text-transform: uppercase;
        }

        p {
            font-size: 18px;
            line-height: 22px;
            text-align: justify;
            padding: 10px;
        }

        .card-container {
            background-color: #ffffff;
            border-radius: 10px;
            color: #000000;
            padding-top: 30px;
            position: relative;
            width: 500px;
            height: 650px;
            max-width: 100%;
            text-align: center;
            border: 2px solid #000000;
        }

        .card-container .round {
            border: 2px solid #c9b06f;
            border-radius: 10px;
            padding: 2px;
        }

        .skills {
            background-color: #3e0b16;
            text-align: center;
            color: #ffffff;
            padding: 2px;
            margin-top: 0px;
            border-radius: 10px;
            position: absolute;
            bottom: 26;
        }

        .skills ul {
            list-style-type: none;
            margin: 3;
            padding: 2px;
            text-align:center;
        }

        .skills ul li {
            border: 2px solid #ffffff;
            border-radius: 10px;

            font-size: 30px;
            margin: 0 2px 2px 0;
            padding: 2px;
            text-align:center;
        }

        .card {
            position: relative;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-direction: column;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 0 solid rgba(0, 0, 0, 0.125);
            border-radius: 10px;
        }
        table.custom_class {
            margin: 0 auto;
            line-height:22px;
            font-size:13px;
            font-family:Arial, Verdana, Tahoma, Helvetica, sans-serif;
            font-weight:400;
            text-decoration:none;
            color:#000; 
            white-space:pre-wrap;
        }
        table.custom_class th {
            padding: 8px;
            color:#fff; 
            background-color:#3e0b16;
        }
        table.custom_class td {
            padding: 8px;
            border:solid 1px #3e0b16;
        }
        table.custom_class tr {
            margin:0;
            padding:4px;
        }
        </style>
