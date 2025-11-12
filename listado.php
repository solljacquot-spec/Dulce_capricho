<?php
include "conexion.php";
include "header.php";

$result = $conn->query("SELECT id_usuario, nombre, email FROM usuario ORDER BY id_usuario ASC");
?>
<main style="padding:2rem;">
  <h2 style="color:#a12270ff; text-align:center;">Listado de Usuarios</h2>
  <?php if ($result && $result->num_rows > 0): ?>
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%; background:white; border-collapse: collapse; text-align:center;">
      <tr style="background-color:#f8c6d8; color:#a12270ff;">
        <th>ID Usuario</th>
        <th>Nombre</th>
        <th>Email</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['id_usuario']); ?></td>
        <td><?php echo htmlspecialchars($row['nombre']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p style="text-align:center;">No hay usuarios registrados.</p>
  <?php endif; ?>
</main>
<?php include 'footer.php'; $conn->close(); ?>
