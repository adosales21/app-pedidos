```php
<?php 
require_once("conector.php");
$objetoConexion = new claseConexionCRUD();

$mensaje = "";

/* GUARDAR */
if (isset ($_POST['guardar'])){
    $objetoConexion->insertarDato(
        "detalle_pedido",
        ["id_pedido", "id_producto", "cantidad","precio"],
        [
            $_POST['id_pedido'],
            $_POST['id_producto'],
            $_POST['cantidad'],
            $_POST['precio']
        ]
    );
    $mensaje = "Detalle guardado correctamente";
}

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $objetoConexion->eliminarDato(
        "detalle_pedido",
        "id_detalle",
        $_GET['eliminar']
    );
    $mensaje = "Detalle eliminado";
}

/* EDITAR */
$detalleEditar = null;
if (isset($_GET['editar'])) {
    $detalle = $objetoConexion->seleccionarDato(
        "detalle_pedido",
        "id_detalle",
        $_GET['editar']
    );
    $detalleEditar = $detalle->fetch_assoc();
}

/* MODIFICAR */
if (isset($_POST['modificar'])) {
    $camValo = [
        "id_pedido" => $_POST['id_pedido'],
        "id_producto" => $_POST['id_producto'],
        "cantidad" => $_POST['cantidad'],
        "precio" => $_POST['precio']
    ];

    $objetoConexion->modificarDato(
        "detalle_pedido",
        $camValo,
        "id_detalle",
        $_POST['id']
    );

    $mensaje = "Detalle modificado";
}

/* LISTAS */
$pedidos = $objetoConexion->obtenerTodo("pedidos");
$productos = $objetoConexion->obtenerTodo("productos");

/* CONSULTA */
$consulta = "SELECT d.*, p.id_pedido, pr.nombre AS producto
             FROM detalle_pedido d
             JOIN pedidos p ON d.id_pedido = p.id_pedido
             JOIN productos pr ON d.id_producto = pr.id_producto";

$resultado = $objetoConexion->lupa($consulta);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detalle Pedido</title>
</head>

<body>

<h2>Detalle de Pedido</h2>

<?php if ($mensaje != "") { ?>
    <p><?= $mensaje ?></p>
<?php } ?>

<form method="POST" action="SistemaDetalle.php" class="formulario">

    <input type="hidden" name="id" value="<?= $detalleEditar['id_detalle'] ?? '' ?>">

    <!-- PEDIDO -->
    <select name="id_pedido" required>
        <option value="">Pedido</option>
        <?php while ($p = $pedidos->fetch_assoc()) { ?>
            <option value="<?= $p['id_pedido'] ?>"
                <?= (isset($detalleEditar['id_pedido']) && $detalleEditar['id_pedido'] == $p['id_pedido']) ? "selected" : "" ?>>
                Pedido #<?= $p['id_pedido'] ?>
            </option>
        <?php } ?>
    </select>

    <!-- PRODUCTO -->
    <select name="id_producto" required>
        <option value="">Producto</option>
        <?php while ($pr = $productos->fetch_assoc()) { ?>
            <option value="<?= $pr['id_producto'] ?>"
                <?= (isset($detalleEditar['id_producto']) && $detalleEditar['id_producto'] == $pr['id_producto']) ? "selected" : "" ?>>
                <?= $pr['nombre'] ?>
            </option>
        <?php } ?>
    </select>

    <input type="number" name="cantidad" placeholder="Cantidad"
        value="<?= $detalleEditar['cantidad'] ?? '' ?>" required>

    <input type="text" name="precio" placeholder="Precio"
        value="<?= $detalleEditar['precio'] ?? '' ?>" required>

    <?php if ($detalleEditar) { ?>
        <button type="submit" name="modificar">Modificar</button>
    <?php } else { ?>
        <button type="submit" name="guardar">Guardar</button>
    <?php } ?>

</form>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Pedido</th>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Acciones</th>
    </tr>

    <?php while ($row = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id_detalle'] ?></td>
            <td><?= $row['id_pedido'] ?></td>
            <td><?= $row['producto'] ?></td>
            <td><?= $row['cantidad'] ?></td>
            <td>$<?= $row['precio'] ?></td>
            <td>
                <a href="?editar=<?= $row['id_detalle'] ?>">Editar</a>
                <a href="?eliminar=<?= $row['id_detalle'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
```
