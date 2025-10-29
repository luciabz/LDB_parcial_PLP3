<?php
// ldb_formulario.php
// Procesa la suscripción
session_start();
require_once 'ldb_conexion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'], $_POST['email'])) {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    if ($nombre && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Buscar usuario o crearlo
        $stmt = $conn->prepare('SELECT ldb_id FROM ldb_usuarios WHERE ldb_email=?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->bind_result($user_id);
        if ($stmt->fetch()) {
            $_SESSION['usuario_id'] = $user_id;
        } else {
            $stmt->close();
            $stmt2 = $conn->prepare('INSERT INTO ldb_usuarios (ldb_nombre, ldb_email) VALUES (?, ?)');
            $stmt2->bind_param('ss', $nombre, $email);
            $stmt2->execute();
            $_SESSION['usuario_id'] = $stmt2->insert_id;
            $stmt2->close();
        }
        $stmt->close();
        echo '<p style="color: var(--azul-medio);">¡Gracias por suscribirte, ' . htmlspecialchars($nombre) . '!</p>';
    } else {
        echo '<p style="color: red;">Datos inválidos. Intenta nuevamente.</p>';
    }
}
?>
