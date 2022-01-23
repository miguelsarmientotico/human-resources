<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">    
        <title>CONSTANCIA DE PRE-INSCRIPCIÓN</title>
    </head>
    <body>
        <div style="float: left; padding-top: 52px; padding-left: 173px;">
            <img style='display:block; position:absolute; width:125px; height:171px;' id='base64image'
            src="<?php echo 'data:image/jpeg;base64,'.$foto;?>"/>
        </div>
        <div style="background-image: url('https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/carnet/carnetmorado_500_300_3.png');width:500px; height:300px; background-repeat: no-repeat; background-position: center; margin-left: 150px; margin-top: 20px;">
            <table>
                <tr style="font-family: 'Merriweather', serif; color: #000000; font-size: 20px;  font-weight: bold; text-align: right; ">
                    <td style="padding-top: 75px; padding-left: 265px;">
                        {{ $proceso_fase->nombre }}
                    </td>
                </tr>
            </table>
            <table>
                <tr style="font-family: 'Merriweather', serif; color: #000000; text-align: left; ">
                    <td style="padding-top: 11px; width: 250px; padding-left: 174px; font-size: 14px;  font-weight: bold;">
                    {{ $user->fathername }} {{ $user->mothername }}, <br>{{ $user->firstname }}
                    </td>
                    <td style="padding-top: 25px; padding-left: 10px; font-size: 30px;  font-weight: bold; text-align: left; "> 
                    O1
                    </td>
                </tr>
            </table>
            <table>
                <tr style="font-family: 'Merriweather', serif; color: #000000; text-align: left; ">
                    <td style="padding-top: 12px; padding-left: 210px; font-size: 18px;  font-weight: bold;">
                        {{$inscripcion->inscripcion_carnet->codigo}}
                    </td>
                    <td style="padding-top: 6px; padding-left: 10px; font-size: 13px; width:150; font-weight: bold; text-align: center;"> 
                        {{$inscripcion->escuela_area->escu}}-{{$inscripcion->escuela_area->nesc}}<br>                           
                        Nro. Doc.: {{$user->ndoc}}
                    </td>
                </tr>
            </table>
            <table>
                <tr style="font-family: 'Merriweather', serif; color: #000000; text-align: left; ">
                    <td style="padding-top: 25px; padding-left: 20px; width:160px; font-size: 13px;  font-weight: bold;">
                    {{$inscripcion->inscripcion_carnet->localizacion->nomb_loca}}<BR>
                    AULA: {{$inscripcion->inscripcion_carnet->aula}}<BR>
                    </td>
                    <td style="padding-top: 25px; padding-left: 68px; font-size: 14px;  font-weight: bold; text-align: left;"> 
                        {{$inscripcion->inscripcion_carnet->localizacion->puer_loca}}<br>                           
                        {{$inscripcion->inscripcion_carnet->localizacion->hing_loca}} (Hora ingreso local)
                    </td>
                </tr>
            </table>
        </div>
        <div style="font-family: 'Merriweather', serif; color: #000000; font-size: 30px; font-weight: bold; text-align: center; padding-top: 10px;">
            <u>MAPA DE LA PUERTA DE INGRESO</u>
        </div>
        <div>
            @if ($inscripcion->escuela_area->area == 1)
                <img style='width:400px; height:300px; margin-left: 200px;' src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/carnet/mapa_biomedicas.jpg"/>
            @elseif ($inscripcion->escuela_area->area == 2)
            <img style='width:400px; height:300px; margin-left: 200px;' src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/carnet/mapa_ingenierias.jpg"/>
            @elseif ($inscripcion->escuela_area->area == 3)
                @if (str_contains($inscripcion->inscripcion_carnet->localizacion->puer_loca, 'Aurora'))
                    <img style='width:400px; height:300px; margin-left: 200px;' src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/carnet/mapa_ingenierias.jpg"/>
                @elseif (str_contains($inscripcion->inscripcion_carnet->localizacion->puer_loca, 'Pilar'))
                    <img style='width:400px; height:300px; margin-left: 200px;' src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/carnet/mapa_biomedicas.jpg"/>
                @endif
            @endif                
        </div>
        <div style="font-family: 'Merriweather', serif; color: #000000; font-size: 16px; font-weight: bold; text-align: center; padding-top: 10px; width: 700px; padding-left: 45px;">
            <u>EN CUMPLIMIENTO DE LAS NORMAS SANITARIAS, EL POSTULANTE DEBERÁ ASISTIR A LAS INSTALACIONES DEL ESTADIO MONUMENTAL DE LA UNSA CON:</u>
        </div>
        <div style="font-family: 'Merriweather', serif; color: #000000; font-size: 16px; text-align: justify; width: 700px; padding-left: 45px;">
            <ol>
                <li>Doble mascarilla (obligatorio).</li>
                <li>Protector facial (obligatorio).</li>
                <li>El postulante deberá portar: Carné de Postulante, DNI original, lápiz HB, borrador, tajador. Así mismo 01 tablero de madera, con la finalidad que este sirva de apoyo y soporte al momento de rendir el examen.</li>
                <li>Está terminantemente prohibido ingresar: Lapiceros, libros, cuadernos, gorros, sombreros, chalinas, mochilas, casacas, poleras con capucha, prendas de vestir con accesorios metálicos, cartucheras,carteras, calculadoras, aretes, collares, relojes, lentes no correspondientes a limitación visual, USB, teléfonos
                    móviles, todo tipo de dispositivos electrónicos. Las damas, deberán llevar el cabello recogido en moño, se recomienda el uso de zapatillas. </li>
                <li>La Universidad NO SE HACE RESPONSABLE de cualquier objeto prohibido que tenga en su poder el postulante el día de la evaluación. Por tanto NO CUSTODIARÁ dichos objetos.</li>
            </ol>
            Incumplir estas normas IMPEDIRÁ EL INGRESO DEL POSTULANTE AL CAMPUS UNIVERSITARIO.
            Así mismo, el ingreso clandestino y uso de cualquier dispositivo electrónico de comunicación y transmisión
            en la evaluación será sancionada con la ANULACIÓN DE LA MISMA Y LA NO PARTICIPACIÓN DEL POSTULANTE
            EN LOS SIGUIENTES PROCESOS DE ADMISIÓN DE LA UNSA.
        </div>
        <div style="font-family: 'Merriweather', serif; color: #000000; font-size: 16px; font-weight: bold; text-align: center; width: 700px; padding-left: 45px;">
            <table>
                <tr>
                    <td>
                    DIRECCIÓN UNIVERSITARIA DE ADMISIÓN 
                    </td>
                    <td>
                    COMISIÓN DE PROCESOS DE SELECCIÓN
                    </td>
                </tr>
            </table>
        </div>
    </body>
</html>
<style>
        @page {  
            size: a4 portrait;
            margin: 0;
            margin-top: 0;
            margin-bottom: 0;
            margin-left:0;
            background-color: #ffffff;
        }
        
</style>