<?php
// ldb_formulario.php
// Procesa la suscripción
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'], $_POST['email'])) {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    if ($nombre && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<p style="color: var(--azul-medio);">¡Gracias por suscribirte, ' . htmlspecialchars($nombre) . '!</p>';
    } else {
        echo '<p style="color: red;">Datos inválidos. Intenta nuevamente.</p>';
    }
}
?>
