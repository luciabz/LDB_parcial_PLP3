<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'ldb_db'; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
} else {
    // Solo para depuración, comentar o eliminar en producción
    // echo '<p style="color:green">Conexión exitosa a la base de datos.</p>';
}
$conn->set_charset('utf8');