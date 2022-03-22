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
    </body>
</html>
<style>
        @page {  
            size: a4 portrait;
            margin: 4;
            margin-top: 4;
            margin-bottom: 4;
            margin-left:4;
            background-color: #ffffff;
        }

</style>
