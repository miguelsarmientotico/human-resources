<table>
    <thead>
    <tr>
        <th>Apellidos y Nombres</th>
        <th>Fecha de Inicio</th>
        <th>Fecha de Finalización</th>
        <th>Estado</th>
    </tr>
    </thead>
    <tbody>
    @foreach($vacaciones as $vacacion)
        <tr>
            <td>{{$vacacion->contrato->persona->apellido_paterno . ' ' . $vacacion->contrato->persona->apellido_materno . ', ' . $vacacion->contrato->persona->nombres}}</td>    
            <td>{{ $vacacion->fecha_inicio }}</td>
            <td>{{ $vacacion->fecha_fin }}</td>
            <td>{{ $vacacion->estado }}</td>
        </tr>
        @foreach($vacacion->previas as $solicitud)
            <tr>
                <td>-</td>
                <td>{{$solicitud->fecha_inicio}}</td>
                <td>{{$solicitud->fecha_fin}}</td>
            </tr>
        @endforeach
    @endforeach
    </tbody>
</table>