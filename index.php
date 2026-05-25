<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manuales del Sistema</title>

    <style>

        body{
            font-family: Arial;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .contenedor{
            width: 90%;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        h1{
            text-align: center;
        }

        .manual{
            margin-bottom: 40px;
        }

        .btn{
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
        }

        iframe{
            width: 100%;
            height: 500px;
            border: 1px solid #ccc;
        }

    </style>
</head>
<body>

<div class="contenedor">

    <h1>Manuales del Sistema</h1>

    <!-- MANUAL CLIENTE -->
    <div class="manual">

        <h2>Manual Cliente</h2>

        <a class="btn"
           href="manuales/manual_cliente.pdf"
           target="_blank">
           Ver PDF
        </a>

        <a class="btn"
           href="manuales/manual_cliente.pdf"
           download>
           Descargar PDF
        </a>

        <br><br>

        <iframe src="manuales/manual_cliente.pdf"></iframe>

    </div>

    <!-- MANUAL REPARTIDOR -->
    <div class="manual">

        <h2>Manual Repartidor</h2>

        <a class="btn"
           href="manuales/manual_repartidor.pdf"
           target="_blank">
           Ver PDF
        </a>

        <a class="btn"
           href="manuales/manual_repartidor.pdf"
           download>
           Descargar PDF
        </a>

        <br><br>

        <iframe src="manuales/manual_repartidor.pdf"></iframe>

    </div>

    <!-- MANUAL ADMIN -->
    <div class="manual">

        <h2>Manual Administrador</h2>

        <a class="btn"
           href="manuales/Manual Administrador.pdf"
           target="_blank">
           Ver PDF
        </a>

        <a class="btn"
           href="manuales/Manual Administrador.pdf"
           download>
           Descargar PDF
        </a>

        <br><br>

        <iframe src="manuales/Manual Administrador.pdf"></iframe>

    </div>

</div>

</body>
</html>