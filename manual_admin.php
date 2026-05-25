<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manual Administrador</title>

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
            height: 600px;
            border: 1px solid #ccc;
        }

    </style>
</head>
<body>

<div class="contenedor">

    <h1>Manual Administrador</h1>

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

</body>
</html>