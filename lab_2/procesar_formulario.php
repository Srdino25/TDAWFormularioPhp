<?php
require __DIR__ . '/conexion.php';
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Procesar formulario</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo 'Este script se ejecuta enviando el formulario. Abre <a href="formulario.html">formulario.html</a>.';
  exit;
}
$nombre = trim($_POST['nombre'] ?? '');
$email  = trim($_POST['email'] ?? '');
$edad   = trim($_POST['edad'] ?? '');
$errores = [];
if ($nombre === '') $errores[] = 'El nombre es requerido.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = 'Email no válido.';
$edadInt = filter_var($edad, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>120]]);
if ($edadInt === false) $errores[] = 'Edad debe ser un entero de 1 a 120.';
if ($errores) {
  echo '<div class="msg">Corrige lo siguiente:<ul>';
  foreach($errores as $e) echo '<li>'.htmlspecialchars($e,ENT_QUOTES,'UTF-8').'</li>';
  echo '</ul></div><p><a href="formulario.html">Volver</a></p>';
} else {
  $sql = "INSERT INTO usuarios (nombre, email, edad) VALUES (?, ?, ?)";
  $stmt = $mysqli->prepare($sql);
  if (!$stmt) die('Error al preparar: '.$mysqli->error);
  $stmt->bind_param('ssi', $nombre, $email, $edadInt);
  if ($stmt->execute()) {
    echo '<div class="msg">Registro exitoso.</div><p><a href="mostrar_datos.php">Ver usuarios</a></p>';
  } else {
    echo 'Error al insertar: '.htmlspecialchars($mysqli->error);
  }
}
?>
</div>
</body>
</html>
