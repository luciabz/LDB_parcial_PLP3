<?php
// ldb_crud.php
// CRUD de canciones y álbumes (solo ejemplo de lectura)
require_once 'ldb_conexion.php';
$res = $conn->query("SELECT c.ldb_id AS id, c.ldb_titulo AS titulo, a.ldb_nombre AS album FROM ldb_canciones c INNER JOIN ldb_albumes a ON c.ldb_album_id = a.ldb_id ORDER BY a.ldb_nombre, c.ldb_titulo");
echo '<table><thead><tr><th>Título</th><th>Álbum</th><th>Acciones</th></tr></thead><tbody>';
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['titulo']) . '</td>';
        echo '<td>' . htmlspecialchars($row['album']) . '</td>';
        echo '<td><button>Editar</button> <button>Borrar</button></td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="3">No hay canciones.</td></tr>';
}
echo '</tbody></table>';
?>
