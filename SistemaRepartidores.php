<?php
require_once("conector.php");
$objetoConexion = new claseConexionCRUD();
$mensaje = "";

// GUARDAR
if (isset($_POST['guardar'])) {

    if (strlen($_POST['telefono']) < 8 || strlen($_POST['telefono']) > 15) {
        $mensaje = "Teléfono inválido";
    } else {
        $objetoConexion->insertarDato(
            "repartidores",
            ["nombre", "telefono"],
            [
                $_POST['nombre'],
                $_POST['telefono'],
            ]
        );
        $mensaje = "Repartidor guardado correctamente";
    }
}

// ELIMINAR
if (isset($_GET['eliminar'])) {

    $objetoConexion->eliminarDato(
        "repartidores",
        "id_repartidor",
        $_GET['eliminar']
    );
    $mensaje = "Repartidor eliminado";
}

// EDITAR
$repartidorEditar = null;
if (isset($_GET['editar'])) {

    $repartidor = $objetoConexion->seleccionarDato(
        "repartidores",
        "id_repartidor",
        $_GET['editar']
    );
    $repartidorEditar = $repartidor->fetch_assoc();
}

// MODIFICAR
if (isset($_POST['modificar'])) {
    if (strlen($_POST['telefono']) < 8 || strlen($_POST['telefono']) > 15) {
        $mensaje = "Teléfono inválido";
    } else {
        $camValo = [
            "nombre" => $_POST['nombre'],
            "telefono" => $_POST['telefono'],
        ];
        $objetoConexion->modificarDato(
            "repartidores",
            $camValo,
            "id_repartidor",
            $_POST['id_repartidor']
        );
        $mensaje = "Repartidor modificado correctamente";
    }
}

// BUSCAR
if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $busqueda = $_GET['buscar'];
    $resultado = $objetoConexion->lupa(
        "SELECT * FROM repartidores WHERE nombre LIKE '%$busqueda%'"
    );
} else {
    $resultado = $objetoConexion->obtenerTodo("repartidores");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistema Repartidores</title>
    <link rel="stylesheet" href="static/estilo.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="dashboard">

    <!-- MENU -->
    <aside class="sidebar">
        <h2 class="logo">
            <i class="fa-solid fa-scissors"></i> PEDIDOS FENIX
        </h2>
        <ul>
            <li><a href="SistemaClientes.php">Clientes</a></li>
            <li><a href="implementaPedidos.php">Pedidos</a></li>
            <li><a href="SistemaProductos.php">Productos</a></li>
            <li><a href="SistemaRestaurante.php">Restaurantes</a></li>
            <li><a href="SistemaRepartidores.php">Repartidores</a></li>
        </ul>
    </aside>

    <main class="contenido">

        <h2>Gestión de Repartidores</h2>

        <?php if ($mensaje != "") { ?>
            <div class="alerta"><?= $mensaje ?></div>
        <?php } ?>

        <!-- BUSCADOR -->
        <form method="GET">
            <input type="text" name="buscar" placeholder="Buscar Repartidor">
            <button type="submit">Buscar</button>
        </form>

        <form method="POST" action="SistemaRepartidores.php" class="formulario">

          
            <input type="hidden" name="id_repartidor" value="<?= $repartidorEditar['id_repartidor'] ?? '' ?>">

            <input type="text" name="nombre" placeholder="Nombre" required
                value="<?= $repartidorEditar['nombre'] ?? '' ?>">

            <input type="text" name="telefono" placeholder="Teléfono" required
                value="<?= $repartidorEditar['telefono'] ?? '' ?>">

            <?php if ($repartidorEditar) { ?>
                <button type="submit" name="modificar">Modificar</button>
            <?php } else { ?>
                <button type="submit" name="guardar">Guardar</button>
            <?php } ?>

        </form>

        <!-- TABLA -->
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>

            <?php while ($registro = $resultado->fetch_assoc()) { ?>
                <tr>
                    <td><?= $registro['id_repartidor'] ?></td>
                    <td><?= $registro['nombre'] ?></td>
                    <td><?= $registro['telefono'] ?></td>
                    <td>
                        <a href="?editar=<?= $registro['id_repartidor'] ?>">Editar</a>
                        <a href="?eliminar=<?= $registro['id_repartidor'] ?>"
                           onclick="return confirm('¿Eliminar repartidor?')">
                           Eliminar
                        </a>
                    </td>
                </tr>
            <?php } ?>

        </table>

    </main>

</div>

</body>
</html>