<?php
// login.php
session_start();
include "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["contrasena"] ?? "");

    if ($email !== "" && $password !== "") {
        $stmt = $conn->prepare("SELECT id_usuario, nombre, contrasena FROM usuario WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id_usuario, $nombre, $hash);
            $stmt->fetch();

            if (password_verify($password, $hash)) {
                $_SESSION["id_usuario"] = $id_usuario;
                $_SESSION["nombre"] = $nombre;
                header("Location: index.php");
                exit();
            } else {
                $mensaje = "❌ Contraseña incorrecta.";
            }
        } else {
            $mensaje = "⚠️ Usuario no encontrado.";
        }
        $stmt->close();
    } else {
        $mensaje = "⚠️ Todos los campos son obligatorios.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Iniciar Sesión - Dulce Capricho</title>
<style>
/* Mantengo tus estilos */
body { background: linear-gradient(to bottom, #f8caca, #f7a6a6); font-family: Arial, sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
.container { width:380px; background:#ffe6e6; padding:30px; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1); text-align:center;}
h2 { color:#c44; margin-bottom:20px; }
input { width:90%; padding:12px; margin:10px 0; border-radius:20px; border:1px solid #c44; }
.btn { background:#c44; color:#fff; padding:10px 25px; border-radius:20px; border:none; cursor:pointer; font-weight:bold; }
.btn:hover { background:#a22; }
.mensaje { color:red; font-size:14px; margin:10px 0; }
</style>
</head>
<body>
<div class="container">
    <h2>Iniciar Sesión</h2>
    <?php if (!empty($mensaje)) echo "<p class='mensaje'>".htmlspecialchars($mensaje)."</p>"; ?>
    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Correo Electrónico" required>
        <input type="password" name="contrasena" placeholder="Contraseña" required>
        <button type="submit" class="btn">Iniciar Sesión</button>
    </form>
    <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
</div>
</body>
</html>
