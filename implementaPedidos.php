<?php
require_once("conector.php");
$objetoConexion = new claseConexionCRUD();

$mensaje = "";

/* ================= GUARDAR ================= */
if (isset($_POST['guardar_todo'])) {

    $objetoConexion->insertarDato(
        "pedidos",
        ["id_cliente", "id_restaurante", "id_repartidor", "fecha", "total"],
        [
            $_POST['id_cliente'],
            $_POST['id_restaurante'],
            $_POST['id_repartidor'],
            $_POST['fecha'],
            $_POST['total']
        ]
    );

    $result = $objetoConexion->lupa("SELECT MAX(id_pedido) as id FROM pedidos");
    $fila = $result->fetch_assoc();
    $id_pedido = $fila['id'];

    foreach ($_POST['id_producto'] as $i => $prod) {
        $objetoConexion->insertarDato(
            "detalle_pedido",
            ["id_pedido", "id_producto", "cantidad", "precio"],
            [
                $id_pedido,
                $prod,
                $_POST['cantidad'][$i],
                $_POST['precio'][$i]
            ]
        );
    }

    $mensaje = "Pedido completo guardado";
}

/* ================= EDITAR ================= */
$pedidoEditar = null;
$detallesEditar = [];

if (isset($_GET['editar'])) {
    $pedido = $objetoConexion->seleccionarDato(
        "pedidos",
        "id_pedido",
        $_GET['editar']
    );
    $pedidoEditar = $pedido->fetch_assoc();

    $det = $objetoConexion->lupa("SELECT * FROM detalle_pedido WHERE id_pedido = " . $pedidoEditar['id_pedido']);
    while ($d = $det->fetch_assoc()) {
        $detallesEditar[] = $d;
    }
}

/* ================= MODIFICAR ================= */
if (isset($_POST['modificar'])) {

    $camValo = [
        "id_cliente" => $_POST['id_cliente'],
        "id_restaurante" => $_POST['id_restaurante'],
        "id_repartidor" => $_POST['id_repartidor'],
        "fecha" => $_POST['fecha'],
        "total" => $_POST['total']
    ];

    $objetoConexion->modificarDato(
        "pedidos",
        $camValo,
        "id_pedido",
        $_POST['id']
    );

    $objetoConexion->lupa("DELETE FROM detalle_pedido WHERE id_pedido = " . $_POST['id']);

    foreach ($_POST['id_producto'] as $i => $prod) {
        $objetoConexion->insertarDato(
            "detalle_pedido",
            ["id_pedido", "id_producto", "cantidad", "precio"],
            [
                $_POST['id'],
                $prod,
                $_POST['cantidad'][$i],
                $_POST['precio'][$i]
            ]
        );
    }

    $mensaje = "Pedido modificado correctamente";
}

$clientes = $objetoConexion->obtenerTodo("clientes");
$restaurantes = $objetoConexion->obtenerTodo("restaurantes");
$repartidores = $objetoConexion->obtenerTodo("repartidores");

$consultaProductos = "SELECT * FROM productos";

$consulta = "SELECT 
    p.id_pedido,
    c.nombre AS cliente,
    r.nombre AS restaurante,
    rep.nombre AS repartidor,
    pr.nombre AS producto,
    d.cantidad,
    d.precio,
    p.fecha,
    p.total
FROM pedidos p
INNER JOIN clientes c ON p.id_cliente = c.id_cliente
INNER JOIN restaurantes r ON p.id_restaurante = r.id_restaurante
INNER JOIN repartidores rep ON p.id_repartidor = rep.id_repartidor
INNER JOIN detalle_pedido d ON p.id_pedido = d.id_pedido
INNER JOIN productos pr ON d.id_producto = pr.id_producto
ORDER BY p.id_pedido DESC";

$resultado = $objetoConexion->lupa($consulta);
?>

<!DOCTYPE html>
<html>
<head>
<title>Sistema de Pedidos</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* ===== RESET ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* ===== BODY ===== */
body{
    display:flex;
    background:#0f0f10;
    color:#fff;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:250px;
    height:100vh;
    background: linear-gradient(180deg, #7a0c0c, #300202);
    padding:20px;
    position:fixed;
}

.sidebar h2{
    text-align:center;
    margin-bottom:30px;
}

.sidebar ul{
    list-style:none;
}

.sidebar ul li{
    margin:15px 0;
}

.sidebar ul li a{
    text-decoration:none;
    color:#fff;
    display:block;
    padding:10px;
    border-radius:8px;
    transition:0.3s;
}

.sidebar ul li a:hover{
    background:#b11212;
}

/* ===== CONTENIDO ===== */
form, table, h3, p{
    margin-left:270px;
    padding:15px;
}

/* ===== FORM ===== */
form{
    background:#1c1c1e;
    border-radius:12px;
    margin-top:20px;
    box-shadow:0 0 15px rgba(255,0,0,0.2);
}

select, input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:none;
    border-radius:8px;
    background:#2a2a2d;
    color:#fff;
    outline:none;
}

select:focus, input:focus{
    border:1px solid #b11212;
}

/* FILAS */
.fila{
    display:flex;
    gap:10px;
    margin-bottom:10px;
}

.fila select{ flex:2; }
.fila input{ flex:1; }

/* BOTONES */
button{
    background:linear-gradient(45deg, #b11212, #ff2b2b);
    border:none;
    padding:10px 15px;
    color:#fff;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
}

/* MENSAJE */
p{
    background:#b11212;
    border-radius:8px;
    width:fit-content;
}

/* TABLA */
table{
    width:90%;
    border-collapse:collapse;
    background:#1c1c1e;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#7a0c0c;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #333;
}

tr:hover{
    background:#2a2a2d;
}

a{
    color:#ff4d4d;
    font-weight:bold;
    text-decoration:none;
}

a:hover{
    text-decoration:underline;
}

/* RESPONSIVE */
@media(max-width:900px){

    .sidebar{
        width:100%;
        height:auto;
        position:relative;
    }

    form, table, h3, p{
        margin-left:0;
    }

    .fila{
        flex-direction:column;
    }

    table{
        font-size:12px;
    }
}

</style>

</head>

<body>

<aside class="sidebar">
<h2><i class="fa-solid fa-scissors"></i> PEDIDOS FENIX</h2>
<ul>
<li><a href="SistemaClientes.php">Clientes</a></li>
<li><a href="implementaPedidos.php">Pedidos</a></li>
<li><a href="SistemaProductos.php">Productos</a></li>
<li><a href="SistemaRestaurante.php">Restaurantes</a></li>
<li><a href="SistemaRepartidores.php">Repartidores</a></li>
</ul>
</aside>

<?php if ($mensaje != "") { ?>
<p><?= $mensaje ?></p>
<?php } ?>

<form method="POST">

<?php if ($pedidoEditar) { ?>
<input type="hidden" name="id" value="<?= $pedidoEditar['id_pedido'] ?>">
<?php } ?>

<select name="id_cliente" required>
<option>Cliente</option>
<?php while ($c = $clientes->fetch_assoc()) { ?>
<option value="<?= $c['id_cliente'] ?>"
<?= ($pedidoEditar && $pedidoEditar['id_cliente']==$c['id_cliente'])?"selected":"" ?>>
<?= $c['nombre'] ?>
</option>
<?php } ?>
</select>

<select name="id_restaurante" id="id_restaurante" required>
<option>Restaurante</option>
<?php while ($r = $restaurantes->fetch_assoc()) { ?>
<option value="<?= $r['id_restaurante'] ?>"
<?= ($pedidoEditar && $pedidoEditar['id_restaurante']==$r['id_restaurante'])?"selected":"" ?>>
<?= $r['nombre'] ?>
</option>
<?php } ?>
</select>

<select name="id_repartidor" required>
<option>Repartidor</option>
<?php while ($rep = $repartidores->fetch_assoc()) { ?>
<option value="<?= $rep['id_repartidor'] ?>"
<?= ($pedidoEditar && $pedidoEditar['id_repartidor']==$rep['id_repartidor'])?"selected":"" ?>>
<?= $rep['nombre'] ?>
</option>
<?php } ?>
</select>

<input type="datetime-local" name="fecha" value="<?= $pedidoEditar['fecha'] ?? '' ?>" required>
<input type="text" name="total" id="total" readonly value="<?= $pedidoEditar['total'] ?? '' ?>">

<hr>

<div id="contenedorProductos">

<?php if (!empty($detallesEditar)) { ?>
<?php foreach ($detallesEditar as $d) { ?>

<div class="fila">
<select name="id_producto[]" class="producto">
<?php
$productos = $objetoConexion->lupa($consultaProductos);
while ($p = $productos->fetch_assoc()) { ?>
<option value="<?= $p['id_producto'] ?>"
data-precio="<?= $p['precio'] ?>"
data-rest="<?= $p['id_restaurante'] ?>"
<?= ($p['id_producto']==$d['id_producto'])?"selected":"" ?>>
<?= $p['nombre'] ?>
</option>
<?php } ?>
</select>

<input type="number" name="cantidad[]" class="cantidad" value="<?= $d['cantidad'] ?>">
<input type="text" name="precio[]" class="precio" value="<?= $d['precio'] ?>">
</div>

<?php } ?>

<?php } else { ?>

<div class="fila">
<select name="id_producto[]" class="producto">
<?php
$productos = $objetoConexion->lupa($consultaProductos);
while ($p = $productos->fetch_assoc()) { ?>
<option value="<?= $p['id_producto'] ?>"
data-precio="<?= $p['precio'] ?>"
data-rest="<?= $p['id_restaurante'] ?>">
<?= $p['nombre'] ?>
</option>
<?php } ?>
</select>

<input type="number" name="cantidad[]" class="cantidad">
<input type="text" name="precio[]" class="precio">
</div>

<?php } ?>

</div>

<button type="button" onclick="agregarProducto()">Agregar producto</button>

<br><br>

<?php if ($pedidoEditar) { ?>
<button type="submit" name="modificar">Guardar</button>
<?php } else { ?>
<button type="submit" name="guardar_todo">Guardar</button>
<?php } ?>

</form>

<hr>

<h3>Pedidos Registrados</h3>

<table border="1">
<tr>
<th>Cliente</th>
<th>Restaurante</th>
<th>Repartidor</th>
<th>Producto</th>
<th>Cantidad</th>
<th>Precio</th>
<th>Fecha</th>
<th>Total</th>
<th>Acciones</th>
</tr>

<?php while ($row = $resultado->fetch_assoc()) { ?>
<tr>
<td><?= $row['cliente'] ?></td>
<td><?= $row['restaurante'] ?></td>
<td><?= $row['repartidor'] ?></td>
<td><?= $row['producto'] ?></td>
<td><?= $row['cantidad'] ?></td>
<td>$<?= number_format($row['precio'],2) ?></td>
<td><?= $row['fecha'] ?></td>
<td>$<?= number_format($row['total'],2) ?></td>
<td><a href="?editar=<?= $row['id_pedido'] ?>">Editar</a></td>
</tr>
<?php } ?>

</table>

<script>
function agregarProducto(){
var cont=document.getElementById("contenedorProductos");
var nuevo=cont.children[0].cloneNode(true);

var inputs=nuevo.getElementsByTagName("input");
for(var i=0;i<inputs.length;i++){
inputs[i].value="";
}

cont.appendChild(nuevo);
}

document.addEventListener("change",function(e){
if(e.target.classList.contains("producto")){
var precio=e.target.options[e.target.selectedIndex].getAttribute("data-precio");
var fila=e.target.parentNode;
fila.querySelector(".precio").value=precio;
}
});

document.addEventListener("input",function(){
var cantidades=document.getElementsByClassName("cantidad");
var precios=document.getElementsByClassName("precio");

var total=0;

for(var i=0;i<cantidades.length;i++){
var c=parseFloat(cantidades[i].value)||0;
var p=parseFloat(precios[i].value)||0;
total+=c*p;
}

document.getElementById("total").value=total.toFixed(2);
});

document.getElementById("id_restaurante").addEventListener("change",function(){
var rest=this.value;
var selects=document.getElementsByClassName("producto");

for(var i=0;i<selects.length;i++){
var opciones=selects[i].options;

for(var j=0;j<opciones.length;j++){
var idRest=opciones[j].getAttribute("data-rest");

if(rest==""||idRest==rest){
opciones[j].style.display="block";
}else{
opciones[j].style.display="none";
}
}
}
}); 