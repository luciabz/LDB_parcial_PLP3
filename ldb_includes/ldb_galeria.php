<?php
// ldb_galeria.php
// Muestra la galería de canciones/álbumes
require_once 'ldb_conexion.php';

$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
$sql = "SELECT c.ldb_id AS id, c.ldb_titulo AS titulo, c.ldb_duracion AS duracion, c.ldb_archivo AS archivo, a.ldb_nombre AS album, a.ldb_artista AS artista, a.ldb_genero AS genero, a.ldb_portada AS portada FROM ldb_canciones c INNER JOIN ldb_albumes a ON c.ldb_album_id = a.ldb_id";
if ($q) {
    $sql .= " WHERE c.ldb_titulo LIKE '%$q%' OR a.ldb_nombre LIKE '%$q%' OR a.ldb_artista LIKE '%$q%' OR a.ldb_genero LIKE '%$q%'";
}
$sql .= " ORDER BY a.ldb_nombre, c.ldb_titulo";
$res = $conn->query($sql);
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo '<div class="ms-card" data-id="' . $row['id'] . '">';
        echo '<img src="' . htmlspecialchars($row['portada']) . '" alt="Portada Álbum">';
        echo '<div class="ms-titulo">' . htmlspecialchars($row['titulo']) . '</div>';
        echo '<div class="ms-artista">' . htmlspecialchars($row['artista']) . '</div>';
        echo '<div class="ms-genero">' . htmlspecialchars($row['genero']) . '</div>';
        echo '<button class="ms-favorito" title="Agregar a favoritos">&#9825;</button>';
        echo '<audio src="' . htmlspecialchars($row['archivo']) . '" preload="none" style="display:none;"></audio>';
        echo '</div>';
    }
} else {
    echo '<p style="grid-column: 1/-1; text-align:center;">No se encontraron canciones.</p>';
}
?>
