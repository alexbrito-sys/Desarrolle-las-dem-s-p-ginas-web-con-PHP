<?php
$producto = $_GET["producto"] ?? "Desconocido";

$archivoPedidos = "pedidos.json";
$pedidos = file_exists($archivoPedidos) ? json_decode(file_get_contents($archivoPedidos), true) : [];

// Guardar pedido
if (isset($_POST["cliente"])) {
    $pedidos[] = [
        "cliente" => $_POST["cliente"],
        "producto" => $_POST["producto"],
        "fecha" => date("Y-m-d H:i")
    ];
    file_put_contents($archivoPedidos, json_encode($pedidos, JSON_PRETTY_PRINT));
    $mensaje = "Pedido realizado correctamente.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Realizar Pedido</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Realizar Pedido</h1>
<a href="index.php" class="btn">Volver</a>

<?php if (!empty($mensaje)) echo "<p class='ok'>$mensaje</p>"; ?>

<form method="POST" class="form">
    <input type="hidden" name="producto" value="<?= $producto; ?>">
    <p>Producto seleccionado: <strong><?= $producto; ?></strong></p>
    
    <input type="text" name="cliente" placeholder="Nombre del cliente" required>
    <button class="btn">Confirmar Pedido</button>
</form>

<h2>Pedidos Realizados</h2>

<table>
    <tr><th>Cliente</th><th>Producto</th><th>Fecha</th></tr>
    <?php foreach ($pedidos as $p): ?>
        <tr>
            <td><?= $p["cliente"]; ?></td>
            <td><?= $p["producto"]; ?></td>
            <td><?= $p["fecha"]; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
