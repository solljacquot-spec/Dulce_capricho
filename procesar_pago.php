<?php
// procesar_pago.php (versión que valida y registra en BD si quieres separar lógica)
session_start();
include "conexion.php";

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tarjeta = preg_replace('/\s+/', '', trim($_POST['tarjeta'] ?? ''));
    $cvv = trim($_POST['cvv'] ?? '');
    $metodo_pago = trim($_POST['metodo_pago'] ?? 'Desconocido');

    // Validación básica
    if (preg_match('/^[0-9]{13,19}$/', $tarjeta) && preg_match('/^[0-9]{3,4}$/', $cvv)) {
        // Calcular total
        $total = 0;
        if (!empty($_SESSION['carrito'])) {
            foreach ($_SESSION['carrito'] as $item) {
                $total += $item['precio'] * $item['cantidad'];
            }
        }

        // Insertar pedido y detalles (igual que en pago.php)
        $insert = $conn->prepare("INSERT INTO pedidos (id_usuario, total, metodo_pago, estado, fecha_pedido) VALUES (?, ?, ?, 'Pagado', NOW())");
        $insert->bind_param("ids", $_SESSION['id_usuario'], $total, $metodo_pago);
        $insert->execute();
        $id_pedido = $conn->insert_id;

        $detalle = $conn->prepare("INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
        foreach ($_SESSION['carrito'] as $item) {
            if (!isset($item['id'])) continue;
            $id_producto = (int)$item['id'];
            $cantidad = (int)$item['cantidad'];
            $precio = (float)$item['precio'];
            $detalle->bind_param("iidd", $id_pedido, $id_producto, $cantidad, $precio);
            $detalle->execute();
        }

        $p = $conn->prepare("INSERT INTO pagos (id_pedido, metodo_pago, monto, fecha_pago) VALUES (?, ?, ?, NOW())");
        $p->bind_param("isd", $id_pedido, $metodo_pago, $total);
        $p->execute();

        $_SESSION['carrito'] = [];
        header("Location: comprobante.php?id_pedido=" . $id_pedido);
        exit();
    } else {
        header("Location: pago.php?error=Datos de tarjeta inválidos");
        exit();
    }
} else {
    header("Location: pago.php");
    exit();
}
?>
