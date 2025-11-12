<?php
// comprobante.php
session_start();
include("conexion.php");

// Verificar sesión
if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['nombre'])) {
    header("Location: login.php");
    exit();
}

// Verificar ID del pedido
if (!isset($_GET['id_pedido'])) {
    header("Location: index.php");
    exit();
}

$id_pedido = (int) $_GET['id_pedido'];

// Obtener datos del pedido (sin tabla usuarios)
$sql = "SELECT id_pedido, total, metodo_pago, fecha_pedido 
        FROM pedidos 
        WHERE id_pedido = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_pedido);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();

if (!$pedido) {
    echo "<h2>No se encontró el comprobante solicitado.</h2>";
    exit();
}

// Obtener detalle del pedido
$det = $conn->prepare("SELECT d.cantidad, d.precio_unitario, pr.nombre 
                       FROM detalle_pedido d
                       JOIN productos pr ON d.id_producto = pr.id
                       WHERE d.id_pedido = ?");
$det->bind_param("i", $id_pedido);
$det->execute();
$detalles = $det->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Comprobante de compra</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    background-color: #ffe6eb;
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: 100vh;
    padding-top: 50px;
}
.comprobante {
    background-color: #fff0f4;
    padding: 30px;
    border-radius: 20px;
    width: 500px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    color: #a03c59;
}
h2 {
    text-align: center;
    color: #b94a67;
    margin-bottom: 20px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    padding: 10px;
    text-align: left;
}
th {
    background-color: #f9c6d0;
    color: #333;
    border-radius: 10px;
}
tr:nth-child(even) {
    background-color: #fff7f9;
}
.total {
    text-align: right;
    font-weight: bold;
    margin-top: 15px;
    color: #b94a67;
}
button {
    display: block;
    margin: 25px auto 0;
    background-color: #b94a67;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s;
}
button:hover {
    background-color: #a03c59;
}
.info {
    font-size: 14px;
    margin-top: 10px;
}
</style>
</head>
<body>

<div class="comprobante">
    <h2>Comprobante de compra</h2>

    <div class="info">
        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($_SESSION['nombre']); ?></p>
        <p><strong>Fecha:</strong> <?php echo date("d/m/Y H:i", strtotime($pedido['fecha_pedido'])); ?></p>
        <p><strong>Método de pago:</strong> <?php echo htmlspecialchars($pedido['metodo_pago']); ?></p>
    </div>

    <table>
        <tr>
            <th>Producto</th>
            <th>Cant.</th>
            <th>Precio</th>
        </tr>
        <?php while($fila = $detalles->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
            <td><?php echo $fila['cantidad']; ?></td>
            <td>$<?php echo number_format($fila['precio_unitario'], 2, ',', '.'); ?></td>
        </tr>
        <?php } ?>
    </table>

    <div class="total">
        Total pagado: $<?php echo number_format($pedido['total'], 2, ',', '.'); ?>
    </div>

    <button onclick="window.location.href='index.php'">Volver al inicio</button>
</div>

</body>
</html>
