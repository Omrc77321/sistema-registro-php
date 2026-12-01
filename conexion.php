<?php
$host = getenv('DB_HOST') ?: 'sql.freedb.tech';
$usuario = getenv('DB_USER') ?: 'u_GFaJXu';
$password = getenv('DB_PASS') ?: '4LrVRe1brp5t';
$base_datos = getenv('DB_NAME') ?: 'freedb_KFhrSM0h';

$conn = new mysqli($host, $usuario, $password, $base_datos);
$conexion = $conn;

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
