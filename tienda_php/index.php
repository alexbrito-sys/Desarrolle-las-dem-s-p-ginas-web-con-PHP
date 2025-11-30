<?php
// Cargar productos
$productos = file_exists("productos.json") ? json_decode(file_get_contents("productos.json"), true) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda en Línea</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Tienda en Línea</h1>
<a href="admin.php" class="btn">Administrar Productos</a>

<div class="contenedor">
<?php foreach ($productos as $p): ?>
    <div class="card">
        <h3><?= $p["nombre"]; ?></h3>
        <p>Precio: $<?= $p["precio"]; ?></p>
        <a href="pedido.php?producto=<?= urlencode($p["nombre"]); ?>" class="btn">Comprar</a>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
