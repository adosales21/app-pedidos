<?php
require_once("conector.php");
$objetoConexion = new claseConexionCRUD();

$mensaje = "";


if (isset($_POST['guardar'])) {

    if (strlen($_POST['telefono']) < 8 || strlen($_POST['telefono']) > 15) {
        $mensaje = "Teléfono inválido";
    } else {
        $objetoConexion->insertarDato(
            "clientes",
            ["nombre", "telefono", "direccion"],
            [
                $_POST['nombre'],
                $_POST['telefono'],
                $_POST['direccion'],
            ]
        );
        $mensaje = "Cliente guardado correctamente";
    }
}

if (isset($_GET['eliminar'])) {

    $objetoConexion->eliminarDato(
        "clientes",
        "id_cliente",
        $_GET['eliminar']
    );
    $mensaje = "Cliente eliminado";
}


$clienteEditar = null;
if (isset($_GET['editar'])) {

    $cliente = $objetoConexion->seleccionarDato(
        "clientes",
        "id_cliente",
        $_GET['editar']
    );
    $clienteEditar = $cliente->fetch_assoc();
}


if (isset($_POST['modificar'])) {
    if (strlen($_POST['telefono']) < 8 || strlen($_POST['telefono']) > 15) {
        $mensaje = "Teléfono inválido";
    } else {
        $camValo = [
            "nombre" => $_POST['nombre'],
            "telefono" => $_POST['telefono'],
            "direccion" => $_POST['direccion'],
        ];
        $objetoConexion->modificarDato(
            "clientes",
            $camValo,
            "id_cliente",
            $_POST['id']
        );
        $mensaje = "Cliente modificado correctamente";
    }
}


if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $buscar = $_GET['buscar'];
    $busquedaCliente = "SELECT * FROM clientes
                            WHERE nombre LIKE '%$buscar%'";
    $recibeResultadosCliente = $objetoConexion->lupa($busquedaCliente);
} else 
{
    $recibeResultadosCliente = $objetoConexion->obtenerTodo("clientes");
}
?>
<!DOCTYPE html>
<html>
<head>
    <head>
        <title>Sistema Cliente</title>
        <link rel="stylesheet" href="static/estilo.css">
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    </head>
    <title>Sistema Cliente</title>
</head>
<body>
    <!-- Ctrl + K y Ctrl + C         **********Comentarios ***********  -->
    <div class="dashboard">
        <!-- MENU -->
        <aside class="sidebar">
            <h2 class="logo">
                <i class="fa-solid fa-scissors"></i> PEDIDOS  FENIX
            </h2>
            <ul>
                <!-- LINKS -->
                <li><a href="SistemaClientes.php"><i class="fa-solid fa-users"></i> Clientes</a></li>
                <li><a href="implementaPedidos.php"><i class="fa-solid fa-basket-shopping"></i> Pedidos</a></li>
                <li><a href="SistemaProductos.php"><i class="fa-solid fa-burger"></i> Productos</a></li>
                <li><a href="SistemaRestaurante.php"><i class="fa-solid fa-house"></i> Restaurantes</a></li>
                <li><a href="SistemaRepartidores.php"><i class="fa-solid fa-motorcycle"></i> Repartidores</a></li>
            </ul>
        </aside>

        <main class="contenido">
            <header class="topbar">
                <h2>Gestión de Clientes</h2>
            </header>
            <div class="contenedor">
                <?php if ($mensaje != "") { ?>
                    <div class="alerta">
                        <?= $mensaje ?>
                    </div>
                <?php } ?>

                <!-- BUSCADOR -->
                <form method="GET" class="search-box">
                    <input type="text" name="buscar" placeholder="Buscar cliente">
                    <button type="submit">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>

                <!-- FORMULARIO -->
                <form method="POST" action="SistemaClientes.php" class="formulario">
                <input type="hidden" name="id" value="<?= $clienteEditar['id_cliente'] ?? '' ?>">

                    <input type="text"name="nombre" placeholder="Nombre" required
                        value="<?= $clienteEditar['nombre'] ?? '' ?>">

                    <input type="text" name="telefono" placeholder="Telefono" required
                        value="<?= $clienteEditar['telefono'] ?? '' ?>">

                    <input type="text" name="direccion" placeholder="Dirección" required
                        value="<?= $clienteEditar['direccion'] ?? '' ?>">

                    <?php if ($clienteEditar) { ?>
                        <button type="submit" name="modificar">
                            <i class="fa-solid fa-pen"></i> Modificar
                        </button>

                    <?php } 
                    else 
                    { ?>
                        <button type="submit" name="guardar">
                            <i class="fa-solid fa-save"></i> Guardar
                        </button>
                    <?php 
                    } ?>
                </form>

                <!-- TABLA -->
                <table class="tabla">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Telefono</th>
                        <th>Dirección</th>
                        <th>Acciones</th>
                    </tr>
                    <?php while ($registroCliente = $recibeResultadosCliente->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $registroCliente['id_cliente'] ?></td>
                            <td><?= $registroCliente['nombre'] ?></td>
                            <td><?= $registroCliente['telefono'] ?></td>
                            <td><?= $registroCliente['direccion'] ?></td>
                            <td>
                                <a class="btn-editar"
                                    href="?editar=<?= $registroCliente['id_cliente'] ?>">Editar
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a class="btn-eliminar"
                                    href="?eliminar=<?= $registroCliente['id_cliente'] ?>"
                                    onclick="return confirm('¿Eliminar cliente?')">
                                    <i class="fa-solid fa-trash"></i> Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php 
                    } ?>
                </table>
            </div>
        </main>
    </div>
</body>
</html>