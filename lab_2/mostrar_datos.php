<?php
require __DIR__ . '/conexion.php';


function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$ok = $_GET['ok'] ?? '';
$per_page = 5;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;
$total = 0;
$resTotal = $mysqli->query("SELECT COUNT(*) AS c FROM usuarios");
if ($resTotal) { $row = $resTotal->fetch_assoc(); $total = (int)$row['c']; }
$total_pages = max(1, (int)ceil($total / $per_page));
$stmt = $mysqli->prepare("SELECT id, nombre, email, edad FROM usuarios ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param('ii', $per_page, $offset);
$stmt->execute();
$res = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Usuarios Registrados</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="wrap">
    <h1>Usuarios Registrados</h1>
    <?php if ($ok === 'edit'): ?><div class="msg">Se Guardaron los Cambios.</div><?php endif; ?>
    <?php if ($ok === 'del'): ?><div class="msg">Registro eliminado.</div><?php endif; ?>
    <p><a class="btn primary" href="formulario.html">+ Nuevo usuario...</a></p>
    <?php if ($res && $res->num_rows > 0): ?>
      <table>
        <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Edad</th><th class="muted">Acciones</th></tr></thead>
        <tbody>
          <?php while($row = $res->fetch_assoc()): ?>
            <tr>
              <td><?=h($row['id'])?></td>
              <td><?=h($row['nombre'])?></td>
              <td><?=h($row['email'])?></td>
              <td><?=h($row['edad'])?></td>
              <td class="actions">
                <a class="btn primary" href="editar.php?id=<?=h($row['id'])?>">Editar</a>
                <form action="eliminar.php" method="POST" onsubmit="return confirm('¿Eliminar registro #<?=h($row['id'])?>?');">
                  <input type="hidden" name="id" value="<?=h($row['id'])?>">
                  <button class="btn danger" type="submit">Eliminar</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <p class="muted">Total: <?= $total ?> registros.</p>
    <?php else: ?>
      <p>No hay usuarios registrados.</p>
    <?php endif; ?>
  </div>
</body>
</html>
