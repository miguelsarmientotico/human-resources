<html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Observaciones</title>
        <style>

            body {
                font-size: 15px;
                font-family: 'Poppins', sans-serif;
                background-color: hsl(0, 0%, 98%);
                text-align: center;
            }
            h1{
                font-weight: 200;
                color: hsl(234, 12%, 34%);
            }
            @media (max-width: 400px) {
                h1 {
                    font-size: 1.5rem;
                }
            }
            .header {
                text-align: center;
                line-height: 0.8;
                margin-bottom: 10px;
                margin-top: 10px;
            }
            .box p {
                color: hsl(229, 6%, 66%);
            }
            .box {
                border-radius: 5px;
                padding: 10px;
                margin: 10px;
            }
            @media (max-width: 450px) {
                .box {
                    height: auto;
                }
            }
            @media (max-width: 950px) and (min-width: 450px) {
                .box {
                    text-align: center;
                    height: auto;
                }
            }
            .cyan {
                border: 3px solid hsl(180, 62%, 55%);
            }
            .red {
                border: 3px solid hsl(0, 78%, 62%);
            }
            @media (min-width: 950px) {
                .row1-container {
                    display: flex;
                }
                .box-down {
                    position: relative;
                }
                .box {
                    width: 120%;
                }
            }
        </style>
    </head>
    <body>
        <table style="margin-left: auto; margin-right: auto;">
            <tr>
                <td>
                    <tr><img style="border-radius: 4px; width: 300px; float: center;" src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/recursoshumanos/recursoshumanos_guinda_negro_recortada.png">
                    <br>
                    <div class="header">
                        <h2><b>Observaciones</b></h2>
                    </div>
                    </tr>
                </td>
                <td>
                    <div class="text-left">
                        <p>Buen dia.</p>
                        <br>
                        <p>Le informamos que los datos en los siguientes formularios contienen algunas observaciones:</p>
                        <br>
                        @foreach ($errores as $error)
                            <p>{!! $error !!}</p>
                        @endforeach
                        <br>
                        <p>Atentamente.</p>
                        <p><b>Soporte RRHH</b></p>
                    </div>
                </td>
            </tr>
        </table>
    </body>
</html>
