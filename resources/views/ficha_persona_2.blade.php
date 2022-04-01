<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">    
        <title>CONSTANCIA DE PRE-INSCRIPCIÓN</title>
    </head>
    <body>
<h1>Ficha Persona</h1>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nombres</th>
            <th>Apellido Paterno</th>
            <th>Apellido Materno</th>
            <th>nacionalidad</th>
            <th>sexo</th>
        </tr>
        <tr>
            <td>{{ $persona->id }}</td>
            <td>{{ $persona->nombres }}</td>
            <td>{{ $persona->apellido_paterno }}</td>
            <td>{{ $persona->apellido_materno }}</td>
            <td>{{ $persona->nacionalidad }}</td>
            <td>{{ $persona->sexo }}</td>
        </tr>
    </table>
    <table class="table table-bordered">
        <tr>
            <th>fecha nacimiento</th>
            <th>correo institucional</th>
            <th>correo principal</th>
            <th>telefono</th>
            <th>celular</th>
            <th>estado civil</th>
            <th>grupo sanguineo</th>
        </tr>
        <tr>
            <td>{{ $persona->fecha_nacimiento }}</td>
            <td>{{ $persona->correo_institucional }}</td>
            <td>{{ $persona->correo_principal }}</td>
            <td>{{ $persona->telefono }}</td>
            <td>{{ $persona->celular }}</td>
            <td>{{ $persona->estado_civil }}</td>
            <td>{{ $persona->grupo_sanguineo }}</td>
        </tr>
    </table>

    <br>

        
    <table class="table table-bordered">
        <!-- <tr>

            <th>Descripcion</th>
            <th>Escuela de Grado</th>
            <th>Institución</th>
            <th>Tipo de Institución</th>
            <th>Fecha de Obtención</th>
        
        </tr> -->
        <!-- <tr> -->
        <?php
                    $i=1;
                    foreach ($estudio as $r)
                    {
                        echo'<tr>';
                        //     <th scope="row">'.$i.'</td>';
                        // echo'<td scope="row">'.$i.'</td>';
                        echo'<td scope="row">'.$r->descripcion.'</td>';
                        echo'<td scope="row">'.$r->escuela_grado.'</td>';
                        echo'<td scope="row">'.$r->institucion.'</td>';
                        echo'<td scope="row">'.$r->tipo_institucion.'</td>';
                        echo'<td scope="row">'.$r->fecha_obtencion.'</td>';
                        echo'<tr>';
                        // echo'.$r->descripcion.';
                    $i++;
                    }
          ?>
          <!-- </tr> -->
    </table>

    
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