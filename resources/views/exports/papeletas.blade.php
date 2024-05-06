<table>
    <thead>
        <tr>
            <th>NUMERO DE PAPELETA</th>
            <th>USUARIO</th>
            <th>TIPO DE PAPELETA</th>
            <th>DEPENDENCIA ORIGEN</th>
            <th>DEPENDENCIA DESTINO</th>
            <th>DESTINO</th>
            <th>ASUNTO</th>
            <th>OBSERVACIONES</th>
            <th>FECHA</th>
            <th>HORA SALIDA</th>
            <th>HISTORIAL-UBICACIONES</th>
            <th>HORA EN DESTINO</th>
            <th>UBICACION EN DESTINO</th>
            <th>HORA RETORNO PROPUESTO</th>
            <th>HORA RETORNO</th>
            <th>ESTADO</th>
        </tr>
    </thead>
    <tbody>
        @foreach($papeletas as $p)
        <tr>
            <td>{{$p->correlativo}}</td>
            <td>{{$p->user->name}}</td>
            <td>{{$p->tipo_papeleta->nombre}}</td>
            <td>
                @if($p->rol_informacion_documento_legajo)
                {{$p->rol_informacion_documento_legajo->dependencia->nombre}}
                @endif
            </td>
            <td>
                @if($p->dependencia_destino)
                {{$p->dependencia_destino->nombre}}
                @endif
            </td>
            <td>{{$p->destino}}</td>
            <td>{{$p->asunto}}</td>
            <td>{{$p->observaciones}}</td>
            <td>{{$p->fecha}}</td>
            <td>{{$p->hora_salida}}</td>
            <td>
                @if(count($p->historial_hora_lugar) > 0)
                <ul>
                    @foreach ($p->historial_hora_lugar as $valor)
                    <li>({{$p->hora_destino}}, [{{$p->latitud}}, {{$p->longitud}}]),</li>
                    @endforeach
                </ul>
                @endif
            </td>
            <td>{{$p->hora_destino}}</td>
            <td>
                @if($p->latitud & $p->longitud)
                {{$p->latitud}}, {{$p->longitud}}
                @endif
            </td>
            <td>{{$p->hora_retorno_propuesto}}</td>
            <td>{{$p->hora_retorno}}</td>
            <td>{{$p->estado}}</td>
        </tr>
        @endforeach
    </tbody>
</table>