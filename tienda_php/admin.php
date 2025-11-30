<?php
$archivo = "productos.json";
$productos = file_exists($archivo) ? json_decode(file_get_contents($archivo), true) : [];

// Agregar producto
if (isset($_POST["nombre"]) && isset($_POST["precio"])) {
    $productos[] = [
        "nombre" => $_POST["nombre"],
        "precio" => $_POST["precio"]
    ];
    file_put_contents($archivo, json_encode($productos, JSON_PRETTY_PRINT));
}

// Eliminar producto
if (isset($_GET["del"])) {
    unset($productos[$_GET["del"]]);
    file_put_contents($archivo, json_encode(array_values($productos), JSON_PRETTY_PRINT));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Productos</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Administración de Productos</h1>
<a href="index.php" class="btn">Volver</a>

<form method="POST" class="form">
    <input type="text" name="nombre" placeholder="Nombre del producto" required>
    <input type="number" name="precio" placeholder="Precio" required>
    <button class="btn">Agregar</button>
</form>

<h2>Lista de Productos</h2>

<table>
    <tr><th>Nombre</th><th>Precio</th><th>Acción</th></tr>
    <?php foreach ($productos as $i => $p): ?>
        <tr>
            <td><?= $p["nombre"]; ?></td>
            <td>$<?= $p["precio"]; ?></td>
            <td><a class="btn-del" href="?del=<?= $i; ?>">Eliminar</a></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
