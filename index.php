<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>MusicStream - Babasónicos</title>
	<link rel="stylesheet" href="ldb_css/ldb_estilos.css">
	<link rel="icon" type="image/png" href="ldb_assets/ldb_images/logo.png">
</head>
<body>
	<!-- Header/Navegación principal -->
	<header class="ms-header">
		<nav class="ms-nav" aria-label="Navegación principal">
			<div class="ms-logo">
				<img src="https://png.pngtree.com/png-clipart/20220823/original/pngtree-music-logo-png-image_8470640.png" alt="Logo MusicStream" height="48">
				<span>MusicStream</span>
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
	if ($nombre) {
		echo '<div class="ms-bienvenida-navbar">¡Bienvenido/a, ' . htmlspecialchars($nombre) . '!</div>';
	}
	?>
			</div>
			<ul class="ms-menu">
				<li><a href="#galeria">Catálogo</a></li>
				<li><a href="#formulario">Suscripción</a></li>
                <li><a href="#crud">Panel de Control</a></li>
			</ul>
		</nav>
	</header>


	<main>
	

		<!-- Sección de busqueda y galeria de canciones/albumes -->
		<section id="galeria" class="ms-galeria-section">
			<h1>Canciones de Babasónicos</h1>
			<form id="busqueda-form" class="ms-busqueda-form" method="GET" action="">
				<input type="text" name="q" placeholder="Buscar por artista, género o álbum" aria-label="Buscar">
				<button type="submit">Buscar</button>
			</form>
			<div id="ms-galeria" class="ms-galeria">
				   <?php include 'ldb_includes/ldb_galeria.php'; ?>
			</div>
		</section>

		<!-- Reproductor de musica -->
		<section class="ms-reproductor-section" aria-label="Reproductor de música">
			<div id="ms-reproductor" class="ms-reproductor">
				   <!-- El reproductor se renderiza dinámicamente con JS -->
			</div>
		</section>
		
		<!-- Botón para ir a la página de suscripción -->
		<section id="formulario" class="ms-form-section">
			<h2>¿Aún no tienes perfil?</h2>
			<a href="suscribirse.php" class="ms-form-btn">Ir a Suscribirse</a>
		</section>

		<!-- Panel CRUD -->
		<section id="crud" class="ms-crud-section">
			<h2>Panel de Control</h2>
			<div id="ms-crud-panel">
				   <?php include 'ldb_includes/ldb_crud.php'; ?>
			</div>
		</section>
	</main>

	<footer class="ms-footer">
		<p>&copy; 2025 MusicStream - Plataforma de Música Indie. Proyecto académico.</p>
	</footer>

	<script src="ldb_js/ldb_script.js"></script>
</body>
</html>
