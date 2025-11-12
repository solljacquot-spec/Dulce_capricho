<?php
session_start();

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$database = "dulcecapricho";
$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Verificar que venga un ID de producto
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id_producto = intval($_GET['id']);

// Buscar el producto en la base de datos
$sql = "SELECT id, nombre, precio, imagen FROM productos WHERE id = $id_producto LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $producto = $result->fetch_assoc();
    
    // Verificar si ya está en el carrito
    $encontrado = false;
    foreach ($_SESSION['carrito'] as &$item) {
        if ($item['id'] == $producto['id']) {
            $item['cantidad']++;
            $encontrado = true;
            break;
        }
    }
    unset($item);

    // Si no estaba, lo agregamos
    if (!$encontrado) {
        $_SESSION['carrito'][] = [
            'id' => $producto['id'],
            'nombre' => $producto['nombre'],
            'precio' => $producto['precio'],
            'imagen' => $producto['imagen'],
            'cantidad' => 1
        ];
    }

    header("Location: index.php#catalogo");
    exit();
} else {
    echo "Producto no encontrado.";
}
?>
