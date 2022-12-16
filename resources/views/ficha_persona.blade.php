<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title> Datos Personales </title>
    </head>
    <body>
    <div>
            <table>
                <tr style="align-items: center;">
                    <img src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/recursoshumanos/recursoshumanos_guinda_negro_recortada.png" height="90">
                </tr>
            </table>
            <br>
            <br>
            <fieldset>
            <legend style="background-color: #64001D; color: white">Datos Personales</legend>
         
            <br>
            <table class="custom_class" >
                                <tr>       
                                    <th style ="text-align: left;" > <label style=" margin: 4px 0px 0px 4px;">Nombres y apellidos:</label></th>
                                    <td style="width:500px;" >{{$persona->nombres}} {{$persona->apellido_paterno}} {{$persona->apellido_materno}} </td>
                                </tr>
                                <tr>
                                    <th style ="text-align: left"><label style=" margin: 4px 0px 0px 4px;" >Nacionalidad:</label></th>
                                    <td  >{{$persona->nacionalidad}}</td>
                                </tr>
                                <tr>
                                    <th style ="text-align: left"> <label style=" margin: 4px 0px 0px 4px;"> Sexo:</label></th>
                                    <td>{{$persona->sexo}}</td>
                                </tr>
                                <tr>
                                    <th style ="text-align: left"><label style=" margin: 4px 0px 0px 4px;"> Fecha de Nacimiento:</label></th>
                                    <td>{{$persona->fecha_nacimiento}}</td>
                                </tr>
                                <tr>
                                    <th style ="text-align: left"><label style=" margin: 4px 0px 0px 4px;"> Correo Institucional: </label></th>
                                    <td>{{$persona->correo_institucional}}</td>
                                </tr>
                                <tr>
                                    <th style ="text-align: left"><label style=" margin: 4px 0px 0px 4px;"> Principal:</label></th>
                                    <td>{{$persona->correo_principal}}</td>
                                </tr>
                                <!-- <tr>
                                    <th style ="text-align: left"> <label style=" margin: 4px 0px 0px 4px;"> Telefono: </label></th>
                                    <td>{{$persona->telefono}}</td>
                                </tr>
                                <tr>
                                    <th style ="text-align: left"><label style=" margin: 4px 0px 0px 4px;"> Celular: </label></th>
                                    <td>{{$persona->celular}}</td>
                                </tr> -->
                                <tr>
                                    <th style ="text-align: left"><label style=" margin: 4px 0px 0px 4px;">Estado Civil:</label></th>
                                    <td>{{$persona->estado_civil}}</td>
                                </tr>
                                <tr>
                                    <th style ="text-align: left"><label style=" margin: 4px 0px 0px 4px;"> Grupo Sanguineo:</label></th>
                                    <td>{{$persona->grupo_sanguineo}}</td>
                                </tr>
                            
                    <!-- </th> -->
                
            </table>
        </fieldset>
    </div>
    <br>
    <!-- <hr style="width:80%; color:#3e0b16;"> -->
    @if (count($estudios) != 0)
    <fieldset>
        <legend style="background-color: #64001D; color: white">Estudios Realizados</legend>
        <br>
            <table class="custom_class">
                <tr>
                    <th>N°</th>
                    <th>Grados</th>
                    <th>Escuela Grados</th>
                    <th>Nombre de la Institución</th>
                    <th>Tipo de Institución</th>
                </tr>
                <?php
                    $i=1;
                    foreach ($estudios as $r)
                    {
                        echo'<tr>
                            <td scope="row">'.$i.'</td>';
                        echo'<td>'.$r->descripcion.'</td>';
                        echo'<td>'.$r->escuela_grado.'</td>';
                        echo'<td>'.$r->institucion.'</td>';
                        echo'<td>'.$r->tipo_institucion.'</td>';
                        echo'</tr>';
                    $i++;
                    }
                ?>
        </table>
    </fieldset>
    @endif
    @if (count($idioma) != 0)
    <div >
    <fieldset>
        <legend style="background-color: #64001D; color: white">Idiomas</legend>
        <br>
            <table class="custom_class">
                <tr>
                    <th>N°</th>
                    <th>Tipo de idioma</th>
                    <th>Nivel Conversación</th>
                    <th>Nivel de Escritura</th>
                    <th>Descripción</th>
                </tr>
                <?php
                    $i=1;
                    foreach ($idioma as $r)
                    {
                        echo'<tr>
                            <td scope="row">'.$i.'</td>';

                        if ($r->es_principal == true)
                            echo'<td> PRINCIPAL</td>';
                        elseif ($r->es_principal == false)
                            echo'<td> ADICIONAL </td>';
                        if ($r->nivel_conversacion == "BÁSICO")
                            echo'<td> BASICO </td>';
                        elseif ($r->nivel_conversacion == "INTERMEDIO")
                            echo'<td> INTERMEDIO </td>';
                        elseif ($r->nivel_conversacion == "AVANZADO")
                            echo'<td> AVANZADO </td>';
                        if ($r->nivel_escritura == "BÁSICO")
                            echo'<td> BASICO </td>';
                        elseif ($r->nivel_escritura == "INTERMEDIO")
                            echo'<td> INTERMEDIO </td>';
                        elseif ($r->nivel_escritura == "AVANZADO")
                            echo'<td> AVANZADO </td>';
                        echo'<td>'.$r->descripcion.'</td>';
                        echo'</tr>';
                    $i++;
                    }
                ?>
        </table>
    </fieldset>
    </div>
    @endif
    @if (count($familiar) != 0)
    <div >
        <fieldset>
        <legend style="background-color: #64001D; color: white">Familiares</legend>
        <br>
                <table class="custom_class">
                    <tr>
                        <th>N°</th>
                        <th>Tipo</th>
                        <th>Nombres</th>
                        <th>Apellido Paterno</th>
                        <th>Apellido Materno</th>
                    </tr>
                    <?php
                        $i=1;
                        foreach ($familiar as $r)
                        {
                            echo'<tr>
                                <td scope="row">'.$i.'</td>';
                            echo'<td>'.$r->tipo_familiar.'</td>';
                            echo'<td>'.$r->nombres.'</td>';
                            echo'<td>'.$r->apellido_paterno.'</td>';
                            echo'<td>'.$r->apellido_materno.'</td>';
                            echo'</tr>';
                        $i++;
                        }
                    ?>
            </table>
        </fieldset>
    </div>
    @endif
    @if (count($discapacidad) != 0)
    <div >
        <fieldset>
        <legend style="background-color: #64001D; color: white">Discapacidades</legend>
        <br>
                <table class="custom_class">
                    <tr>
                        <th>N°</th>
                        <th>Descripción</th>
                    
                    </tr>
                    <?php
                        $i=1;
                        foreach ($discapacidad as $r)
                        {
                            echo'<tr>
                                <td scope="row">'.$i.'</td>';
                            echo'<td>'.$r->discapacidad.'</td>';
                            echo'</tr>';
                        $i++;
                        }
                    ?>
            </table>
        </fieldset>
    </div>
    @endif
    @if (count($direcciones) != 0)
    <div >
        <fieldset>
        <legend style="background-color: #64001D; color: white">Dirección</legend>
        <br>
                <table class="custom_class">
                    <tr>
                        <th>N°</th>
                        <th>Tipo de Dirección</th>
                        <th>Pais</th>
                        <th>Ubigeo</th>
                        <th>Dirección</th>
                    
                    </tr>
                    <?php
                        $i=1;
                        foreach ($direcciones as $r)
                        {
                            echo'<tr>
                                <td scope="row">'.$i.'</td>';
                            if ($r->tipo == "N")
                                echo'<td> NACIMIENTO</td>';
                            elseif ($r->tipo == "U")
                                echo'<td>DIRECCIÓN ACTUAL</td>';
                            elseif ($r->tipo == "D")
                                echo'<td> DOCUMENTO DE IDENTIDAD</td>';
                            echo'<td>'.$r->pais.'</td>';
                            echo'<td>'.$r->ubigeo.'</td>';
                            echo'<td>'.$r->direccion.'</td>';
                            echo'</tr>';
                        $i++;
                        }
                    ?>
            </table>
        </fieldset>
    </div>
    @endif
    @if (count($historial) != 0)
    <div>
        <fieldset>
        <legend style="background-color: #64001D; color: white">Historial</legend>
        <br>
                <table class="custom_class">
                    <tr>
                        <th>N°</th>
                        <th>Cargo</th>
                        <th>Periodo</th>
                        <th>Fecha Inicio</th>
                        <th>Fecha Fin</th>
                        <th>Hora semanales</th>
                    </tr>
                    <?php
                        $i=1;
                        foreach ($historial as $r)
                        {
                            echo'<tr>
                                <td scope="row">'.$i.'</td>';
                            // echo'<td>'.$r->cargo.'</td>';
                            echo'<td>'.$r->periodo.'</td>';
                            echo'<td>'.$r->fecha_inicio.'</td>';
                            echo'<td>'.$r->fecha_fin.'</td>';
                            echo'<td>'.$r->horas_semanales.'</td>';
                            echo'</tr>';
                        $i++;
                        }
                    ?>
            </table>
        </fieldset>
    </div>
    @endif
    @if (count($reconocimiento) != 0)
    <div >
        <fieldset>
        <legend style="background-color: #64001D; color: white">Reconocimientos</legend>
        <br>
                <table class="custom_class">
                    <tr>
                        <th>N°</th>
                        <th>Reconocimiento</th>
                        <th>Tiempo Efectivo</th>
                        <th>Fecha</th>
                    </tr>
                    <?php
                        $i=1;
                        foreach ($reconocimiento as $r)
                        {
                            echo'<tr>
                                <td scope="row">'.$i.'</td>';
                            echo'<td>'.$r->reconocimiento.'</td>';
                            echo'<td>'.$r->tiempo_efectivo.'</td>';
                            echo'<td>'.$r->fecha.'</td>';
                            echo'</tr>';
                        $i++;
                        }
                    ?>
            </table>
        </fieldset>
    </div>
    @endif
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
            
            /* display: flex; */
            /* align-items: center;
            justify-content: center; */
            /* flex-direction: column;
            border-color: #000000;
            min-height: 400vh;
            margin: 0; */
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
            padding: 0 auto;
            line-height:22px;
            font-size:13px;
            font-family:Arial, Verdana, Tahoma, Helvetica, sans-serif;
            font-weight:400;
            text-decoration:none;
            color:#000; 
            white-space:pre-wrap;
        }
        table.custom_class th {
            padding: 0px;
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
        legend {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            padding: 3px 5px 3px 7px;
            width: auto;
            margin: 0 auto;
        }
        fieldset {
            margin-bottom: 10px;
            display: block;
            border-radius: 4px;
            border: 1px solid #ddd;
            padding: 5px;
        }
    
      

        * {
            box-sizing: border-box;
            }

            #container {
            width: 100%;
            padding: 10px;
            background-color: red;
            display: flex;
            justify-content: space-between;
            }

            .subcontainer-outer {
            width: 49%;
            background-color: green;
            }

            .subcontainer {
            width: 100%;
            background-color: blue;
            display: flex;
            justify-content: space-between;
            }

            .content {
            width: 45%;
            text-align: center;
            background-color: yellow;
            }

       
        </style>
