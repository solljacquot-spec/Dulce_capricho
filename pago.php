<?php
// pago.php
session_start();
include("conexion.php");

// Verificar sesión
if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['nombre'])) {
    header("Location: login.php?msg=Inicia sesión para continuar con el pago");
    exit();
}

// Calcular total desde la sesión carrito
$total = 0;
if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0) {
    foreach ($_SESSION['carrito'] as $item) {
        if (isset($item['precio'], $item['cantidad'])) {
            $total += $item['precio'] * $item['cantidad'];
        }
    }
} else {
    header("Location: micarrito.php");
    exit();
}

// Procesamiento: si deseas que el form vaya a procesar en este archivo, se puede.
// Aquí mantengo comportamiento POST que registra pedido y detalle (como antes).
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $metodo_pago = trim($_POST['metodo_pago'] ?? '');
    $nombre_tarjeta = trim($_POST['nombre_tarjeta'] ?? '');
    $numero_tarjeta = trim($_POST['numero_tarjeta'] ?? '');

    if ($metodo_pago === '' || $nombre_tarjeta === '' || $numero_tarjeta === '') {
        $error = "Complete todos los campos de pago.";
    } else {
        // Registrar pedido
        $insert = $conn->prepare("INSERT INTO pedidos (id_usuario, total, metodo_pago, estado, fecha_pedido) VALUES (?, ?, ?, 'Pagado', NOW())");
        $insert->bind_param("ids", $_SESSION['id_usuario'], $total, $metodo_pago);
        $insert->execute();
        $id_pedido = $conn->insert_id;

        // Registrar detalle_pedido
        $detalle = $conn->prepare("INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
        foreach ($_SESSION['carrito'] as $item) {
            if (!isset($item['id'])) continue;
            $id_producto = (int)$item['id'];
            $cantidad = (int)$item['cantidad'];
            $precio = (float)$item['precio'];
            $detalle->bind_param("iidd", $id_pedido, $id_producto, $cantidad, $precio);
            $detalle->execute();
        }

        // Opcional: registrar en tabla pagos
        $p = $conn->prepare("INSERT INTO pagos (id_pedido, metodo_pago, monto, fecha_pago) VALUES (?, ?, ?, NOW())");
        $p->bind_param("isd", $id_pedido, $metodo_pago, $total);
        $p->execute();

        // Vaciar carrito y redirigir al comprobante
        $_SESSION['carrito'] = [];
        header("Location: comprobante.php?id_pedido=" . $id_pedido);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Pago - Dulce Capricho</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
/* Mantengo tus estilos */
body { background-color:#ffe6eb; 
    font-family:'Poppins',sans-serif; 
    display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0; }
form { background-color:#fff0f4; padding:30px; border-radius:20px; width:380px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#b94a67; margin-bottom:20px; }
label { color:#a03c59; font-weight:600; }
input, select { width:100%; padding:10px; margin:8px 0; border:2px solid #b94a67; border-radius:15px; font-size:14px; outline:none; }
button { width:100%; background-color:#b94a67; color:white; border:none; padding:12px; border-radius:20px; cursor:pointer; font-weight:bold; transition:background 0.3s; }
.total { font-weight:bold; text-align:center; color:#b94a67; margin-top:10px; }
.error { color:red; text-align:center; margin-bottom:10px; }
</style>
</head>
<body>

<form method="POST" action="pago.php">
  <h2>Confirmar compra</h2>

  <?php if (!empty($error)): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

  <label for="metodo_pago">Método de pago:</label>
  <select name="metodo_pago" required>
    <option value="">Seleccione una opción</option>
    <option value="Visa">Visa</option>
    <option value="MasterCard">MasterCard</option>
    <option value="Mercado Pago">Mercado Pago</option>
  </select>

  <label for="nombre_tarjeta">Nombre del titular:</label>
  <input type="text" name="nombre_tarjeta" placeholder="Nombre en la tarjeta" required>

  <label for="numero_tarjeta">Número de tarjeta:</label>
  <input type="text" name="numero_tarjeta" placeholder="XXXX XXXX XXXX XXXX" maxlength="19" required>

  <div class="total">
    Total de la compra: <br>
    $<?php echo number_format($total, 2, ',', '.'); ?>
  </div>

  <button type="submit">Confirmar compra</button>
</form>

</body>
</html>
