<?php
require __DIR__ . '/conexion.php';
function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id     = isset($_POST['id']) ? (int)$_POST['id'] : 0;
  $nombre = trim($_POST['nombre'] ?? '');
  $email  = trim($_POST['email'] ?? '');
  $edad   = trim($_POST['edad'] ?? '');
  $errores = [];
  if ($id <= 0) $errores[] = "ID no válido.";
  if ($nombre === '' || mb_strlen($nombre) < 2 || mb_strlen($nombre) > 100) $errores[] = "Nombre inválido.";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) $errores[] = "Email inválido.";
  $edadInt = filter_var($edad, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>120]]);
  if ($edadInt === false) $errores[] = "Edad debe ser 1-120.";
  if (!$errores) {
    $stmt = $mysqli->prepare("UPDATE usuarios SET nombre=?, email=?, edad=? WHERE id=?");
    if (!$stmt) die('Error al preparar: '.$mysqli->error);
    $stmt->bind_param('ssii', $nombre, $email, $edadInt, $id);
    if ($stmt->execute()) { header('Location: mostrar_datos.php?ok=edit'); exit; }
    else { $errores[] = 'Error al actualizar: '. $mysqli->error; }
  }
}
$id = isset($_GET['id']) ? (int)$_GET['id'] : ($_POST['id'] ?? 0);
if ($id <= 0) { die("ID inválido. <a href='mostrar_datos.php'>Volver</a>"); }
$stmtSel = $mysqli->prepare("SELECT id, nombre, email, edad FROM usuarios WHERE id=?");
$stmtSel->bind_param('i', $id);
$stmtSel->execute();
$res = $stmtSel->get_result();
$u = $res->fetch_assoc();
if (!$u) { die("Registro no encontrado. <a href='mostrar_datos.php'>Volver</a>"); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Editar Usuario</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card">
    <h1>Editar Usuario #<?=h($u['id'])?></h1>
    <?php if (!empty($errores)): ?><div class="msg"><ul><?php foreach($errores as $e) echo '<li>'.h($e).'</li>'; ?></ul></div><?php endif; ?>
    <form action="editar.php" method="POST">
      <input type="hidden" name="id" value="<?=h($u['id'])?>">
      <label for="nombre">Nombre</label>
      <input type="text" id="nombre" name="nombre" required value="<?=h($u['nombre'])?>">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required value="<?=h($u['email'])?>">
      <label for="edad">Edad</label>
      <input type="number" id="edad" name="edad" required min="1" max="120" value="<?=h($u['edad'])?>">
      <button class="btn primary" type="submit">Guardar cambios</button>
    </form>
    <p class="small"><a href="mostrar_datos.php">← Volver al listado</a></p>
  </div>
</body>
</html>
