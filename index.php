<?php
session_start();
include 'conexion.php';
$logueado = isset($_SESSION['nombre']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dulce Capricho - Inicio</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    :root {
      --rosita:#f8c6d8;
      --rosa-claro:#fde2eb;
      --blanco:#fff;
      --dorado:#a12270ff;
      --gris:#555;
    }
    body {
      margin:0;
      font-family:'Poppins',sans-serif;
      background:var(--rosa-claro);
      color:var(--gris);
      scroll-behavior:smooth;
    }
    header {
      background:var(--blanco);
      padding:1rem 2rem;
      display:flex;
      justify-content:space-between;
      align-items:center;
      border-bottom:2px solid #f3c0ce;
      position:sticky;
      top:0;
      z-index:1000;
    }
    .logo img { width:120px; height:60px; }
    nav a {
      margin:0 1rem;
      text-decoration:none;
      color:#e66ba0;
      font-weight:bold;
      transition: color 0.3s;
    }
    nav a:hover { color:#d94d8c; }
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
    .btn-login:hover { background:#d94d8c; }

    .hero {
      display:flex;
      justify-content:center;
      align-items:center;
      padding:4rem 2rem;
      background:linear-gradient(to bottom,#fde1ec,#fbc2d9);
      gap:2rem;
      flex-wrap:wrap;
    }
    .hero img {
      max-width:650px;
      width:100%;
      height:auto;
      order:2;
    }
    .hero-text {
      max-width:500px;
      order:1;
    }
    .hero-text h1 {
      font-size:2.5rem;
      font-weight:bold;
      margin-bottom:1rem;
      color:#e66ba0;
    }
    .hero-text h1 span {
      background:linear-gradient(90deg,#a12270ff,#9a6720ff);
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }

    /* Catálogo */
    .catalogo {
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
      gap:2rem;
      padding:2rem;
    }
    .producto {
      background:var(--blanco);
      border-radius:20px;
      padding:1.5rem;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
      text-align:center;
      transition:transform 0.3s;
    }
    .producto:hover { transform:scale(1.05); }
    .producto img {
      width:100%;
      height:200px;
      object-fit:cover;
      border-radius:15px;
      margin-bottom:1rem;
    }
    .precio {
      color:var(--dorado);
      font-weight:bold;
      margin:0.5rem 0;
    }
    button {
      background:var(--rosita);
      border:none;
      padding:0.7rem 1.2rem;
      border-radius:30px;
      cursor:pointer;
      font-weight:bold;
      color:var(--gris);
      transition:all 0.3s;
    }
    button:hover {
      background:var(--dorado);
      color:var(--blanco);
    }
    footer {
      background:var(--rosita);
      text-align:center;
      padding:1rem;
      margin-top:3rem;
      color:var(--gris);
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
  <?php if (!$logueado): ?>
    <a href="login.php" class="btn-login">Iniciar Sesión</a>
  <?php else: ?>
    <a href="logout.php" class="btn-login">Cerrar Sesión</a>
  <?php endif; ?>
</header>

<section class="hero" id="inicio">
  <div class="hero-text" data-aos="fade-right">
    <h1>🧁<span>ENDULZAMOS TUS MOMENTOS ESPECIALES</span></h1>
    <p>En <b>Dulce Capricho</b> elaboramos postres y pasteles artesanales
    con ingredientes frescos y naturales. Queremos acompañarte en cada momento especial con el sabor y la calidad que merecés.</p>
  </div>
  <img src="cupcakes.png" alt="Cupcakes Dulce Capricho" data-aos="fade-left">
</section>

<!-- CATÁLOGO DINÁMICO -->
<section id="catalogo">
  <h3 style="text-align:center; color: var(--dorado); font-size:2rem;">Nuestro Catálogo</h3>
  <div class="catalogo">
    <?php
    $sql = "SELECT * FROM productos";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
    ?>
        <div class="producto" data-aos="zoom-in">
          <img src="<?php echo htmlspecialchars($row['imagen']); ?>" alt="<?php echo htmlspecialchars($row['nombre']); ?>">
          <h4><?php echo htmlspecialchars($row['nombre']); ?></h4>
          <p><?php echo htmlspecialchars($row['descripcion']); ?></p>
          <p class="precio">$<?php echo number_format($row['precio'], 0, ',', '.'); ?></p>
          <button onclick="agregarCarrito('<?php echo addslashes($row['nombre']); ?>', <?php echo $row['precio']; ?>, <?php echo $row['id']; ?>)">Agregar al carrito</button>
        </div>
    <?php
      endwhile;
    else:
      echo "<p style='text-align:center;'>No hay productos disponibles.</p>";
    endif;
    ?>
  </div>
</section>

<footer>
  <p style="font-weight:bold;">🧁 Dulce Capricho - Endulzamos tus momentos especiales</p>
  <p style="font-size:0.9rem;">© <?php echo date("Y"); ?> Dulce Capricho. Todos los derechos reservados.</p>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ duration: 1000, once: true });

function agregarCarrito(nombreProducto, precio, idProducto) {
  const logueado = <?php echo $logueado ? 'true' : 'false'; ?>;
  if (!logueado) {
    alert("Debes iniciar sesión para agregar productos al carrito.");
    window.location.href = "login.php";
  } else {
    window.location.href = "agregar_carrito.php?id=" + encodeURIComponent(idProducto);
  }
}
</script>

<?php if (isset($_GET["msg"])): ?>
<script>
alert("✅ <?php echo htmlspecialchars($_GET["msg"]); ?>");
</script>
<?php endif; ?>

</body>
</html>
