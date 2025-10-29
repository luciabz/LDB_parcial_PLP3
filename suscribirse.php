<?php
session_start();
$nombre = null;
if (isset($_SESSION['usuario_id'])) {
    require_once 'ldb_includes/ldb_conexion.php';
    $stmt = $conn->prepare('SELECT ldb_nombre FROM ldb_usuarios WHERE ldb_id=?');
    $stmt->bind_param('i', $_SESSION['usuario_id']);
    $stmt->execute();
    $stmt->bind_result($nombre);
    $stmt->fetch();
    $stmt->close();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'], $_POST['email'])) {
    require_once 'ldb_includes/ldb_formulario.php';
    // Redirigir al home después de suscribirse
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suscribirse - MusicStream</title>
    <link rel="stylesheet" href="ldb_css/ldb_estilos.css">
</head>
<body>
    <header class="ms-header">
        <nav class="ms-nav" aria-label="Navegación principal">
            <div class="ms-logo">
                <img src="https://png.pngtree.com/png-clipart/20220823/original/pngtree-music-logo-png-image_8470640.png" alt="Logo MusicStream" height="48">
                <span>MusicStream</span>
            </div>
            <ul class="ms-menu">
                <li><a href="index.php#galeria">Catálogo</a></li>
                <li><a href="perfil.php">Mi Perfil</a></li>
                <li><a href="suscribirse.php">Suscribirse</a></li>
                <li><a href="index.php#crud">Panel Admin</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section class="ms-form-section">
            <h2>Suscríbete a MusicStream</h2>
            <form id="suscripcion-form" class="ms-form" method="POST" action="">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <button type="submit">Suscribirse</button>
            </form>
        </section>
    </main>
    <footer class="ms-footer">
        <p>&copy; 2025 MusicStream - Plataforma de Música Indie. Proyecto académico.</p>
    </footer>
    <script src="ldb_js/ldb_script.js"></script>
</body>
</html>
