<?php
// conexion.php — conexión centralizada MySQLi
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'formulario_db';
$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) { die('Error de conexión: ' . $mysqli->connect_error); }
$mysqli->set_charset('utf8mb4');
