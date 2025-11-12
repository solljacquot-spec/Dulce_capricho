<?php 
// header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dulce Capricho</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    /* Mantuve exactamente los estilos que tenías */
    :root { --blanco:#fff; --rosita:#f8c6d8; --rosa-claro:#fde2eb; --dorado:#a12270ff; --gris:#555; }
    body { margin:0; font-family:'Poppins',sans-serif; background:var(--rosa-claro); color:var(--gris); }
    header { background:var(--blanco); padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; border-bottom:2px solid #f3c0ce; position:sticky; top:0; z-index:1000;}
    .logo img { width:120px; height:60px; object-fit:contain; }
    nav a { margin:0 1rem; text-decoration:none; color:#e66ba0; font-weight:bold; transition: color 0.3s; }
    nav a:hover { color:#d94d8c; }
    .btn-login { background-color:#e66ba0; color:#fff; padding:8px 16px; border-radius:20px; border:none; cursor:pointer; font-weight:bold; text-decoration:none; transition:background 0.3s; }
    .btn-login:hover { background:#d94d8c; }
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
