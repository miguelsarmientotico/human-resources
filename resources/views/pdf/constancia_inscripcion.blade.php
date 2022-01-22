<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <title>FICHA DE INSCRIPCIÓN</title>
</head>
<body>
  
<div style="padding: 0px; width: 100%; text-align: justify;">
  <div>
    <header class="clearfix">
      <div id="titulo" class="clearfix">
        
        <div id="tema">
          <div id="logo3">
              <img src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/Logo_unsa_fondoblanco_pequeño.png">
          </div>
        </div>

        <div id="logo2">
          <img  id='base64image'
                src="<?php echo 'data:image/jpeg;base64,'.$foto;?>"/>
        </div>
        
        <div id="client">
          <div>
            <h4>FICHA DE INSCRIPCIÓN</h4>
            <h2 class="descripción"><d>Usted está inscrito en el proceso de admisión {{ $proceso_fase->nombre }} de la Universidad Nacional de San Agustín de Arequipa.</d></h2>
          </div>    
        </div>
        
      </div>
      <div class="skills">
        <div class="nro">NRO. DE EXPEDIENTE: {{$inscripcion->nro_expediente}}</div>
      </div>
      @if ($proceso_fase->proceso->id == 2)
      <div class="skills">
        <div class="nro">CÓDIGO WEB: {{$inscripcion->codigo_web}}</div>
      </div>
      @endif
    </header>
    <main>
        <div id="subtema">
          <h3>Datos de Inscripción</h3>
        </div>
        <table border="0" cellspacing="0" cellpadding="1">
          <tbody>
            <tr>
              <td scope="row"><b>APELLIDOS Y NOMBRES:</b></td>
              <td>{{ $user->fathername }} {{ $user->mothername }}, {{ $user->firstname }}</td>
            </tr>
            <tr>
              <td scope="row"><b>{{ $user->docuTipo->desc }}:</b></td>
              <td>{{ $user->ndoc }}</td>
            </tr>
            <tr>
              <td scope="row"><b>FECHA DE NACIMIENTO:</b></td>
              <td>{{ $user->postulante->fnac }}</td>
            </tr>
            <tr>
                <td scope="row"><b>ESCUELA PROFESIONAL DE:</b></td>
                <td>{{ $inscripcion->escuela->nesc }}
                  @if ($inscripcion->numesp != 0)
                  - {{$inscripcion->especialidad->nomesp}}
                  @endif
                  @if ($inscripcion->instrumento_id != '')
                  - {{$inscripcion->instrumento->nombre}}
                  @endif
                </td>
            </tr>
            <tr>
                <td scope="row"><b>CONCURSO DE ADMISIÓN:</b></td>
                <td>{{ $proceso_fase->nombre }}</td>
            </tr>
            <tr>
                <td scope="row"><b>MATRIZ DE EVALUACIÓN:</b></td>
                <td>
                  @if ($area == 1)
                    <b>ÁREA BIOMÉDICAS</b>
                  @elseif ($area == 2)
                    <b>ÁREA FISICAS E INGENIERÍAS</b>
                  @else
                    <b>ÁREA SOCIALES</b>
                  @endif
                </td>
            </tr>
          </tbody>
      </table>

      @if ($proceso_fase->proceso->id == 2)
      <div class="info">
          <table>
            <tr>
              <td scope="row"><b>TURNO:</b> {{ $turno->descripcion }} ({{ $turno->inicio }} - {{ $turno->fin }})</td>
            </tr>
            <tr>
              <td scope="row"><b>AULA:</b> {{ $info_grupo->aula->nombre }} - {{ $area_ }}</td>
            </tr>
            <tr>
              <td scope="row"><b>CORREO DE ACCESO:</b> {{$inscripcion->correo_ceprunsa}}</td>
            </tr>
            <tr>
              <td scope="row"><b>CONTRASEÑA:</b> {{ $user->ndoc }}</td>
            </tr>
          </table>
      </div>
      <br>
      <b>Importante: </b> Su correo estará habilitado a partir del 27 de diciembre del 2021.
      @endif
    </main>
    <footer>
      <div class="header">
          <div id="logo1">
            <img style="float: left;" src="https://raw.githubusercontent.com/unsa-cdn/static/master/sisadmision/sisadmision_morado_transparente_pequeño.png">
          </div>
          <div id="logo1">
            <img style="float: right;" src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/logo_ouistransparente_pequeño.png">
          </div>
      </div>
    </footer>
          </div>
          </div>
  </body>
</html>
<style>
@font-face {
  font-family: SourceSansPro;
  src: url(SourceSansPro-Regular.ttf);
}

@page { margin: 30px; }

.clearfix:after {
  content: "";
  display: table;
  clear: both;
}

h1 {
  color: #0087C3;
  
}

a20 {
  font-size:12px;
  line-height:24px
}

a {
  color: #000000;
  text-align: center;
  margin:0;
  font-size:16px;
  line-height:32px;
}

b {
  color: #000000;
  text-decoration: none;
}

c {
  color: #000000;
  font-size: 1em;
  font-weight: bold;
  text-decoration: none;
}

d {
  color: #000000;
  font-size: 0.7em;
  font-weight: normal;
  text-decoration: none;
}

f {
  color: #000000;
  font-size: 0.7em;
  font-weight: bold;
  text-decoration: none;
}

header {
  padding: 10px 0;
  margin-bottom: 20px;
}

#logo1 {
  align: center;
}

#logo3 {
  align: center;
}

#logo3 img {
  height: 80px;
  width: 200px;
}

p.a {
  font-family: "Varela Round",Trebuchet MS,Helvetica,sans-serif
}

#logo2 {
  float: left;
}

#logo2 img {
  height: 178px;
  width:  146px;
  margin-top: 10px;
  margin-left: 10px;
  margin-right: 5px;
}

#oficina {
  text-align: right;
  margin-top: 10px;
}

#client {
  margin-left:10px;
  margin-right: 10px;
}

#tema {
  padding-left: 6px;
  text-align: center;
  border-bottom: 4px solid #d3b26b;
}

#subtema {
  padding-left: 6px;
  text-align: center;
  border-top: 4px solid #d3b26b;
  border-bottom: 4px solid #d3b26b;
}

h2.name {
  font-size: 1em;
  font-weight: normal;
}

h2.descripcion {
  font-size: 0.9em;
  font-weight: normal;
  margin-top: 10px;
  margin-left: 15px;
  margin-right: 15px;
}

h3.name {
  font-size: 1em;
  font-weight: normal;
}

#fecha {
  text-align: right;
}

.header {
  display: inline-block; 
  width: 100%;
}

table {
  width: 100%;
  border-collapse: collapse;
  border-spacing: 0;
  margin-bottom: 20px;
}

table th{
  padding: 5px;
  text-align: right;
  white-space: break-spaces;        
  font-weight: normal;
}

table td {
  padding: 5px;
  text-align: center;
  white-space: break-spaces;
  font-weight: normal;
}

footer {
  color: #d3b26b;
  font-size: 0.8em;
  width: 100%;
  height: 50px;
  position: absolute;
  bottom: 0;
  border-top: 4px solid #d3b26b;
  padding: 8px 0;
  text-align: center;
  font-weight: bold;
}

.skills {
  background-color: #3e0b16;
  text-align: center;
  color: #ffffff;
  padding: 2px;
  border-radius: 10px;
  margin-left: 200px;
  /*margin-right: 50px;*/
  width: 500px;
}

.info {
  border:1px solid black;
  background-color: #f7e5c8;
  text-align: center;
  border-radius: 10px;
  font-family: 'Merriweather', serif;
  font-size: 24px;
  margin: 0 0em 0 5em;
  width: 500px;
}

.nro {
  margin: 3;
  padding: 2px;
  text-align:center;
  border: 2px solid #ffffff;
  font-size: 30px;
  border-radius: 10px;
}

</style>