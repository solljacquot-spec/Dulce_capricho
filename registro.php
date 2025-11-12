<?php
// registro.php
include "conexion.php";
session_start();

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre     = trim($_POST['nombre'] ?? "");
    $email      = trim($_POST['email'] ?? "");
    $contrasena = trim($_POST['contrasena'] ?? "");

    if ($nombre !== "" && $email !== "" && $contrasena !== "") {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mensaje = "⚠️ El correo electrónico no es válido.";
        } else {
            $check = $conn->prepare("SELECT email FROM usuario WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $mensaje = "❌ Este correo ya está registrado.";
            } else {
                $hash = password_hash($contrasena, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("INSERT INTO usuario (nombre, email, contrasena) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $nombre, $email, $hash);

                if ($stmt->execute()) {
                    echo "<script>alert('✅ Usuario registrado correctamente'); window.location='login.php';</script>";
                    exit();
                } else {
                    $mensaje = "❌ Error al registrar: " . htmlspecialchars($stmt->error);
                }
                $stmt->close();
            }
            $check->close();
        }
    } else {
        $mensaje = "⚠️ Todos los campos son obligatorios.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dulce Capricho - Registro</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
    /* Mantengo el estilo original */
    body { margin:0; padding:0; font-family:'Poppins',sans-serif; background:linear-gradient(to bottom,#fbd3e9,#f5a8c5); display:flex; justify-content:center; align-items:center; height:100vh;}
    .container { background:#ffe6eb; padding:40px; border-radius:15px; box-shadow:0 0 15px rgba(0,0,0,0.2); text-align:center; width:350px; }
    h2 { color:#c44d61; }
    .input-box { margin-bottom:15px; text-align:left; }
    .input-box label { color:#c44d61; font-weight:bold; }
    .input-box input { width:100%; padding:10px; border:2px solid #c44d61; border-radius:25px; outline:none; transition:border-color 0.3s; }
    .btn { background:#c44d61; color:white; padding:10px 20px; border:none; border-radius:25px; cursor:pointer; font-weight:bold; transition:background 0.3s; }
    .btn:hover { background:#a93c54; }
    .mensaje { color:red; font-weight:bold; margin-bottom:10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registro</h2>
        <?php if (!empty($mensaje)) echo "<p class='mensaje'>".htmlspecialchars($mensaje)."</p>"; ?>
        <form method="POST" action="registro.php">
            <div class="input-box">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="input-box">
                <label>Correo Electrónico</label>
                <input type="email" name="email" required>
            </div>
            <div class="input-box">
                <label>Contraseña</label>
                <input type="password" name="contrasena" required minlength="6">
            </div>
            <button type="submit" class="btn">Registrarme</button>
        </form>
        <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
</body>
</html>
