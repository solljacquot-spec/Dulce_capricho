<?php
// micarrito.php
session_start();

// Verificar login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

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

// Eliminar producto del carrito por índice
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    if (isset($_SESSION['carrito'][$id])) {
        unset($_SESSION['carrito'][$id]);
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    }
    header("Location: micarrito.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dulce Capricho - Mi Carrito</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>

body { 
    margin:0; font-family:'Poppins',sans-serif; 
    background:linear-gradient(to bottom,#fde2eb,#f9b7c8); 
    color:#555; 
}
header { 
    background:#fff; 
    padding:1rem 2rem; 
    display:flex; 
    justify-content:space-between; 
    align-items:center; 
    border-bottom:2px solid #f3c0ce; 
    position:sticky; 
    top:0; 
    z-index:1000; 
}
.logo img { 
    width:120px; 
    height:60px; 
}
nav a { 
    margin:0 1rem; 
    text-decoration:none; 
    color:#e66ba0; 
    font-weight:bold; 
    transition: color 0.3s; 
}
nav a:hover {
  color: #d94d8c;
}
.btn-login { 
    background-color:#e66ba0; 
    color:white; 
    padding:8px 16px; 
    border-radius:20px; 
    border:none; 
    cursor:pointer; 
    font-weight:bold; 
    text-decoration:none; 
    transition:background 0.3s; 
}
.btn-login:hover {
    background: #d94d8c;
}
.carrito { 
    max-width:900px; 
    margin:30px auto; 
    background:#ffe6eb; 
    border-radius:20px; 
    padding:30px; 
    box-shadow:0 4px 10px rgba(0,0,0,0.1); 
}
.carrito h2 { 
    color:#c44d61; 
    font-size:36px; 
    text-align:center; 
    margin-bottom:30px; 
}
.item { 
    display:flex; 
    justify-content:space-between; 
    align-items:center; 
    background:#fff0f4; 
    border-radius:15px; 
    padding:15px 20px; 
    margin-bottom:20px; 
}
.item strong { 
    color:#c44d61; 
    font-size:20px; 
}
.item button { 
    background:#c44d61; 
    color:white; 
    border:none; 
    padding:8px 15px; 
    border-radius:15px; 
    cursor:pointer; 
}
.total { 
    text-align:right; 
    font-size:22px; 
    font-weight:bold; 
    margin-top:20px; 
    color:#c44d61; 
}
.pago { 
    text-align:right; 
    margin-top:20px; 
}
.pago button { 
    background:#c44d61; 
    color:white; 
    border:none; 
    padding:12px 25px; 
    border-radius:25px; 
    cursor:pointer; 
    font-size:18px; 
}
.pago button:hover { 
    background: #a63b54; 
}
</style>
</head>
<body>
<header>
  <div class="logo"><img src="DC.jpg" alt="Dulce Capricho"></div>
  <nav>
    <a href="index.php">Inicio</a>
    <a href="index.php#catalogo">Catálogo</a>
    <a href="micarrito.php">Mi Carrito</a>
    <a href="sobrenos.php">Sobre Nosotros</a>
  </nav>
  <?php if (!isset($_SESSION['id_usuario'])): ?>
    <a href="login.php" class="btn-login">Iniciar Sesión</a>
  <?php else: ?>
    <a href="logout.php" class="btn-login">Cerrar Sesión</a>
  <?php endif; ?>
</header>

<section class="carrito">
  <h2>🛒 MI CARRITO</h2>

  <?php if (empty($_SESSION['carrito'])): ?>
    <p style="text-align:center; color:#c44d61;">Tu carrito está vacío</p>
  <?php else: ?>
    <?php $total = 0; ?>
    <?php foreach ($_SESSION['carrito'] as $i => $item): ?>
      <div class="item">
        <div>
          <p><strong><?php echo htmlspecialchars($item['producto'] ?? $item['nombre'] ?? 'Producto sin nombre'); ?></strong></p>
          <p>$<?php echo number_format($item['precio'] ?? $item['precio_unitario'] ?? 0, 0, ',', '.'); ?></p>
          <p>Cantidad: <?php echo (int)($item['cantidad'] ?? 1); ?></p>
        </div>
        <a href="micarrito.php?eliminar=<?php echo $i; ?>"><button>Eliminar</button></a>
      </div>
      <?php $total += ($item['precio'] ?? $item['precio_unitario'] ?? 0) * ($item['cantidad'] ?? 1); ?>
    <?php endforeach; ?>

    <div class="total">Total: $<?php echo number_format($total, 0, ',', '.'); ?></div>

    <div class="pago">
      <form action="pago.php" method="post">
        <input type="hidden" name="total" value="<?php echo $total; ?>">
        <button type="submit">Comprar carrito</button>
      </form>
    </div>
  <?php endif; ?>
</section>

</body>
</html>
