<?php
require_once("conector.php");
$objetoConexion = new claseConexionCRUD();

$mensaje = "";

if (isset($_POST['guardar'])) {

    $objetoConexion->insertarDato(
        "productos",
        ["nombre", "precio", "id_restaurante"],
        [
            $_POST['nombre'],
            $_POST['precio'],
            $_POST['id_restaurante']
        ]
    );
    $mensaje = "Producto guardado correctamente";
}

if (isset($_GET['eliminar'])) {

    $objetoConexion->eliminarDato(
        "productos",
        "id_producto",
        $_GET['eliminar']
    );
    $mensaje = "Producto eliminado";
}


$productoEditar = null;

if (isset($_GET['editar'])) {

    $producto = $objetoConexion->seleccionarDato(
        "productos",
        "id_producto",
        $_GET['editar']
    );
    $productoEditar = $producto->fetch_assoc();
}

if (isset($_POST['modificar'])) {

    $camValo = [
        "nombre" => $_POST['nombre'],
        "precio" => $_POST['precio'],
        "id_restaurante" => $_POST['id_restaurante']
    ];

    $objetoConexion->modificarDato(
        "productos",
        $camValo,
        "id_producto",
        $_POST['id']
    );

    $mensaje = "Producto modificado correctamente";
}

if (isset($_GET['buscar']) && $_GET['buscar'] != "") {

    $busqueda = $_GET['buscar'];

    $consulta = "SELECT p.*, r.nombre AS restaurante 
                 FROM productos p
                 JOIN restaurantes r 
                 ON p.id_restaurante = r.id_restaurante
                 WHERE p.nombre LIKE '%$busqueda%'";

    $resultadoBusqueda = $objetoConexion->lupa($consulta);

} else {

    $consulta = "SELECT p.*, r.nombre AS restaurante 
                 FROM productos p
                 JOIN restaurantes r 
                 ON p.id_restaurante = r.id_restaurante";

    $resultadoBusqueda = $objetoConexion->lupa($consulta);
}

$listaRestaurantes = $objetoConexion->obtenerTodo("restaurantes");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistema Productos</title>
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
            <!-- LINKS -->
            <li><a href="SistemaClientes.php"><i class="fa-solid fa-users"></i> Clientes</a></li>
            <li><a href="implementaPedidos.php"><i class="fa-solid fa-basket-shopping"></i> Pedidos</a></li>
            <li><a href="SistemaProductos.php"><i class="fa-solid fa-burger"></i> Productos</a></li>
            <li><a href="SistemaRestaurante.php"><i class="fa-solid fa-store"></i> Restaurantes</a></li>
            <li><a href="SistemaRepartidores.php"><i class="fa-solid fa-motorcycle"></i> Repartidores</a></li>
        </ul>
    </aside>

    <main class="contenido">

        <header class="topbar">
            <h2>Gestión de Productos</h2>
        </header>

        <div class="contenedor">

            <?php if ($mensaje != "") { ?>
                <div class="alerta">
                    <?= $mensaje ?>
                </div>
            <?php } ?>

            <!-- BUSCADOR -->
            <form method="GET" class="search-box">
                <input type="text" name="buscar" placeholder="Buscar producto">
                <button type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <!-- FORMULARIO -->
            <form method="POST" action="SistemaProductos.php" class="formulario">

                <input type="hidden" name="id" value="<?= $productoEditar['id_producto'] ?? '' ?>">

                <input type="text" name="nombre" placeholder="Nombre" required
                    value="<?= $productoEditar['nombre'] ?? '' ?>">

                <input type="text" name="precio" placeholder="Precio" required
                    value="<?= $productoEditar['precio'] ?? '' ?>">

                <!-- SELECT RESTAURANTE -->
                <select name="id_restaurante" required>
                    <option value="">Seleccione restaurante</option>

                    <?php 
                    while ($r = $listaRestaurantes->fetch_assoc()) { 
                        $selected = (isset($productoEditar['id_restaurante']) && $productoEditar['id_restaurante'] == $r['id_restaurante']) ? "selected" : "";
                    ?>
                        <option value="<?= $r['id_restaurante'] ?>" <?= $selected ?>>
                            <?= $r['nombre'] ?>
                        </option>
                    <?php } ?>
                </select>

                <?php if ($productoEditar) { ?>
                    <button type="submit" name="modificar">
                        <i class="fa-solid fa-pen"></i> Modificar
                    </button>
                <?php } else { ?>
                    <button type="submit" name="guardar">
                        <i class="fa-solid fa-save"></i> Guardar
                    </button>
                <?php } ?>

            </form>

            <!-- TABLA -->
            <table class="tabla">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Restaurante</th>
                    <th>Acciones</th>
                </tr>

                <?php while ($registroProductos = $resultadoBusqueda->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $registroProductos['id_producto'] ?></td>
                        <td><?= $registroProductos['nombre'] ?></td>
                        <td>$<?= $registroProductos['precio'] ?></td>
                        <td><?= $registroProductos['restaurante'] ?></td>
                        <td>
                            <a class="btn-editar"
                                href="?editar=<?= $registroProductos['id_producto'] ?>">Editar
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <a class="btn-eliminar"
                                href="?eliminar=<?= $registroProductos['id_producto'] ?>"
                                onclick="return confirm('¿Eliminar producto?')">Eliminar
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            </table>

        </div>
    </main>
</div>

</body>
</html>

