<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Administrador </title>
<a href="manual_admin.php">Manual de Administrador</a>
</a>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

:root{
    --primary:#7c3aed;
    --secondary:#ec4899;
    --dark:#111827;
    --text:#6b7280;
    --white:#ffffff;
    --line:#e5e7eb;

    --shadow:0 10px 28px rgba(0,0,0,.08);
    --hover:0 18px 38px rgba(0,0,0,.12);

    --radius:18px;
    --transition:.3s ease;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    background:
    radial-gradient(circle at top right, rgba(124,58,237,.08), transparent 25%),
    radial-gradient(circle at bottom left, rgba(236,72,153,.08), transparent 25%),
    linear-gradient(135deg,#f8fafc,#eef2ff,#ffffff);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.container{
    width:100%;
    max-width:500px;
    background:var(--white);
    padding:35px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    text-align:center;
    transition:var(--transition);
}

.container:hover{
    transform:translateY(-4px);
    box-shadow:var(--hover);
}

h2{
    margin-bottom:25px;
    font-size:34px;
    font-weight:800;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    -webkit-background-clip:text;
    style="background:black;
}

ul{
    list-style:none;
}

li{
    margin:12px 0;
}

a{
    display:block;
    padding:14px;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:var(--white);
    text-decoration:none;
    border-radius:14px;
    font-weight:700;
    transition:var(--transition);
    box-shadow:0 8px 18px rgba(124,58,237,.18);
}

a:hover{
    transform:translateY(-3px);
    box-shadow:0 14px 24px rgba(236,72,153,.22);
}

@media(max-width:768px){
    .container{
        padding:25px;
    }

    h2{
        font-size:28px;
    }

    a{
        padding:12px;
        font-size:14px;
    }
}
</style>
</head>

<body>

<div class="container">

<h2>Panel de Administración</h2>

<ul>
<li><a href="implementaCliente.php">Clientes</a></li>
<li><a href="implementaRestaurante.php">Restaurantes</a></li>
<li><a href="implementaRepartidor.php">Repartidores</a></li>
<li><a href="implementaProducto.php">Productos</a></li>
<li><a href="implementaPedido.php">Pedidos</a></li>
<li><a href="implementaVenta.php">Ventas</a></li>
<li><a href="backup.php">Hacer respaldo</a></li>
</ul>

<br>

</div>

</body>
</html>