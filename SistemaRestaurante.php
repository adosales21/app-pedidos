<?php
require_once("conector.php");
$objetoConexion = new claseConexionCRUD();

$mensaje = "";

if (isset($_POST['guardar'])) {

    if (strlen($_POST['telefono']) < 8 || strlen($_POST['telefono']) > 15) {
        $mensaje = "Teléfono inválido";
    } else {
        $objetoConexion->insertarDato(
            "restaurantes",
            ["nombre", "direccion", "telefono"],
            [
                $_POST['nombre'], 
                $_POST['direccion'],
                $_POST['telefono'],
               
            ]
        );
        $mensaje = "Restaurante guardado correctamente";
    }
}

if (isset($_GET['eliminar'])) {

    $objetoConexion->eliminarDato(
        "restaurantes",
        "id_restaurante",
        $_GET['eliminar']
    );
    $mensaje = "Restaurante eliminado";
}

    $restauranteEditar = null;
    if(isset($_GET['editar'])){

        $restaurante = $objetoConexion->seleccionarDato(
            "restaurantes",
            "id_restaurante",
            $_GET['editar']
        );
        $restauranteEditar = $restaurante->fetch_assoc();
    }

    if (isset($_POST['modificar'])) {
        if (strlen($_POST['telefono']) < 8 || strlen($_POST['telefono']) > 15) {
            $mensaje = "Teléfono inválido";
        } else {
            $camValo = [
                "nombre" => $_POST['nombre'],
                "direccion" => $_POST['direccion'],
                "telefono" => $_POST['telefono'],
            ];
            $objetoConexion->modificarDato(
                "restaurantes",
                $camValo,
                "id_restaurante",
                $_POST['id']
            );
            $mensaje = "Restaurante modificado correctamente";
        }
    }
    

if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $buscar = $_GET['buscar'];
    $busquedaRestaurantes = "SELECT * FROM restaurantes
                            WHERE nombre LIKE '%$buscar%'";
    $recibeResultadosRestaurante = $objetoConexion->lupa($busquedaRestaurantes);
} else 
{
    $recibeResultadosRestaurante = $objetoConexion->obtenerTodo("restaurantes");
}
?>

<!DOCTYPE html>
<html>
<head>
    <head>
        <title>Sistema Restaurantes</title>
        <link rel="stylesheet" href="static/estilo.css">
        <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    </head>
    <title>Sistema Restaurantes</title>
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
                 <li><a href="SistemaProductos.php"><i class="fa-solid fa-house"></i> Productos </a></li>
                <li><a href="SistemaRestaurante.php"><i class="fa-solid fa-store"></i> Restaurantes</a></li>
                <li><a href="SistemaRepartidores.php"><i class="fa-solid fa-motorcycle"></i> Repartidores</a></li>
            </ul>
        </aside>

        <main class="contenido">
            <header class="topbar">
                <h2>Gestión de Restaurantes</h2>
            </header>
            <div class="contenedor">
                <?php if ($mensaje != "") { ?>
                    <div class="alerta">
                        <?= $mensaje ?>
                    </div>
                <?php } ?>

                <!-- BUSCADOR -->
                <form method="GET" class="search-box">
                    <input type="text" name="buscar" placeholder="Buscar restaurante">
                    <button type="submit">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>

                <!-- FORMULARIO -->
                <form method="POST" action="SistemaRestaurante.php" class="formulario">
                <input type="hidden" name="id" value="<?= $restauranteEditar['id_restaurante'] ?? '' ?>">

                    <input type="text"name="nombre" placeholder="Nombre" required
                        value="<?= $restauranteEditar['nombre'] ?? '' ?>">
                        
                    <input type="text" name="direccion" placeholder="Dirección" required
                        value="<?= $restauranteEditar['direccion'] ?? '' ?>">

                    <input type="text" name="telefono" placeholder="Telefono" required
                        value="<?= $restauranteEditar['telefono'] ?? '' ?>">

                    <?php if ($restauranteEditar) { ?>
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
                        <th>Dirección</th>
                        <th>Telefono</th>
                        <th>Acciones</th>
                    </tr>
                    <?php while ($registroRestaurante = $recibeResultadosRestaurante->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $registroRestaurante['id_restaurante'] ?></td>
                            <td><?= $registroRestaurante['nombre'] ?></td>
                               <td><?= $registroRestaurante['direccion'] ?></td>
                            <td><?= $registroRestaurante['telefono'] ?></td>
                            <td>
                                <a class="btn-editar"
                                    href="?editar=<?= $registroRestaurante['id_restaurante'] ?>">Editar
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a class="btn-eliminar"
                                    href="?eliminar=<?= $registroRestaurante['id_restaurante'] ?>"
                                    onclick="return confirm('¿Eliminar restaurante?')">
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