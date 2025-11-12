<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dulce Capricho - Sobre Nosotros</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    /* Mantengo tu CSS original, con pequeños ajustes de responsive */
    :root { --blanco:#fff; --rosita:#f8c6d8; --rosa-claro:#fde2eb; --dorado:#a12270ff; --gris:#555; }
    body { margin:0; font-family:'Poppins',sans-serif; background:var(--rosa-claro); color:var(--gris); }
    header { background:var(--blanco); padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; border-bottom:2px solid #f3c0ce; position:sticky; top:0; z-index:1000; }
    .logo img { width:120px; height:60px; object-fit:contain; }
    nav a { margin:0 1rem; text-decoration:none; color:#e66ba0; font-weight:bold; transition: color 0.3s; }
    .btn-login { background-color:#e66ba0; color:white; padding:8px 16px; border-radius:20px; border:none; cursor:pointer; font-weight:bold; text-decoration:none; transition:background 0.3s; }
    main { text-align:center; padding:40px 20px; }
    h1 { font-size:42px; color:#ff4c93; text-shadow:2px 2px #ffc3d9; }
    .intro { font-size:18px; margin:20px auto; max-width:800px; line-height:1.6; }
    .team { display:flex; justify-content:center; flex-wrap:wrap; margin-top:30px; gap:20px; }
    .member { text-align:center; background:#fff; padding:15px; border-radius:20px; box-shadow:0 4px 10px rgba(0,0,0,0.1); width:200px; }
    .member img { width:150px; height:150px; border-radius:50%; object-fit:cover; border:4px solid #e66ba0; margin-bottom:10px; }
    .role { font-weight:bold; color:#e66ba0; }
    .outro { margin-top:30px; font-size:16px; max-width:700px; margin-left:auto; margin-right:auto; color:#444; }
    .codigo-etico { background:#fff6f8; padding:50px 20px; margin:60px auto; max-width:900px; border-radius:20px; box-shadow:0 4px 15px rgba(0,0,0,0.1); text-align:center; }
    .circulos { display:flex; justify-content:center; flex-wrap:wrap; gap:25px; }
    .circulo { width:180px; height:180px; background:#f8d3d8; border-radius:50%; display:flex; align-items:center; justify-content:center; padding:20px; box-shadow:0 4px 8px rgba(0,0,0,0.15); transition:transform 0.3s, background 0.3s; }
    .circulo:hover { transform:scale(1.05); background:#f2b9c4; }
    footer { background:var(--rosita); text-align:center; padding:20px; color:var(--gris); margin-top:40px;}
    @media (max-width:600px) { h1{font-size:32px;} .member{width:160px;} .circulo{width:150px;height:150px;} }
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
  <?php if (!isset($_SESSION['nombre'])): ?>
    <a href="login.php" class="btn-login">Iniciar Sesión</a>
  <?php else: ?>
    <a href="logout.php" class="btn-login">Cerrar Sesión</a>
  <?php endif; ?>
</header>

<main>
  <h1>🧁 <span style="background:linear-gradient(90deg,#ff66c4,#ffb347);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">SOBRE NOSOTROS</span> 🧁</h1>
  <p class="intro">Somos una empresa dedicada a la elaboración de pasteles y postres artesanales, preparados con ingredientes frescos, naturales y de la más alta calidad. En Dulce Capricho creemos que cada momento especial merece un sabor único.</p>

  <section class="team">
    <div class="member"><img src="juli.jpeg" alt="Julieta Rojo"><p class="role">Finanzas</p><p class="name">Julieta Rojo</p></div>
    <div class="member"><img src="agus.jpeg" alt="Agustina Bastías"><p class="role">Ventas y Marketing</p><p class="name">Agustina Bastías</p></div>
    <div class="member"><img src="merli.jpeg" alt="Merlina Gatica"><p class="role">Logística</p><p class="name">Merlina Gatica</p></div>
    <div class="member"><img src="sol.jpeg" alt="Sol Jacquot"><p class="role">Producción</p><p class="name">Sol Jacquot</p></div>
    <div class="member"><img src="yael.jpeg" alt="Yael Gil"><p class="role">Producción</p><p class="name">Yael Gil</p></div>
  </section>

  <p class="outro">Más que vender postres, buscamos transmitir felicidad en cada bocado, convirtiendo lo cotidiano en un pequeño capricho que vale la pena disfrutar.</p>

  <section class="codigo-etico">
    <h2>Código Ético</h2>
    <div class="circulos">
      <div class="circulo"><p>Brindar productos de excelente calidad, garantizando higiene, frescura y buen sabor en cada preparación.</p></div>
      <div class="circulo"><p>Cumplir en tiempo y forma con los pedidos, manteniendo la confianza de nuestros clientes.</p></div>
      <div class="circulo"><p>Promover la creatividad y la innovación en todas las etapas de producción y venta.</p></div>
      <div class="circulo"><p>Respetar y valorar a cada cliente, atendiendo sus pedidos con cordialidad y responsabilidad.</p></div>
      <div class="circulo"><p>Fomentar un ambiente de trabajo colaborativo, donde se escuchen las ideas y se respeten los roles de cada integrante.</p></div>
    </div>
  </section>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
