<?php
require __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { die("Acceso no válido. <a href='mostrar_datos.php'>Volver</a>"); }
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) { die("ID inválido. <a href='mostrar_datos.php'>Volver</a>"); }
$stmt = $mysqli->prepare("DELETE FROM usuarios WHERE id=?");

if (!$stmt) die('Error al preparar: '.$mysqli->error);
$stmt->bind_param('i', $id);

if ($stmt->execute()) { header('Location: mostrar_datos.php?ok=del'); exit; }
die('Error al eliminar: '. $mysqli->error);
