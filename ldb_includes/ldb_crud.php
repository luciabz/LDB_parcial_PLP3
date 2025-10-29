<?php
// ldb_crud.php
// CRUD de canciones y álbumes 
require_once 'ldb_conexion.php';
$albumes = $conn->query("SELECT ldb_id, ldb_nombre FROM ldb_albumes ORDER BY ldb_nombre");
echo '<div style="text-align:right; margin-bottom:1rem;">'
    .'<button class="ms-crud-agregar" onclick="document.getElementById(\'ms-modal-agregar\').style.display=\'block\'">+ Agregar Canción</button>'
    .'</div>';

// Modal de agregar canción 
echo '<div id="ms-modal-agregar" class="ms-modal" style="display:none;">'
        .'<div class="ms-modal-content">'
        .'<span class="ms-modal-close" onclick="document.getElementById(\'ms-modal-agregar\').style.display=\'none\'">&times;</span>'
        .'<h3>Agregar Canción</h3>'
        .'<form id="form-agregar-cancion" class="ms-form">'
                .'<label>Título:<input type="text" name="titulo" required></label>'
                .'<label>Álbum:<select name="album_id" required>';
                        if ($albumes && $albumes->num_rows > 0) {
                                $albumes->data_seek(0);
                                while ($alb = $albumes->fetch_assoc()) {
                                        echo '<option value="'.$alb['ldb_id'].'">'.htmlspecialchars($alb['ldb_nombre']).'</option>';
                                }
                        }
        echo '</select></label>'
                .'<label>Duración:<input type="text" name="duracion" placeholder="00:03:30" required></label>'
                .'<label>Archivo MP3:<input type="text" name="archivo" placeholder="ruta/archivo.mp3" required></label>'
                .'<button type="submit">Guardar</button>'
        .'</form>'
        .'<div id="ms-agregar-msg"></div>'
        .'</div>'
        .'</div>';

// AJAX para alta de canción
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_agregar'])) {
        $titulo = trim($_POST['titulo']);
        $album_id = intval($_POST['album_id']);
        $duracion = trim($_POST['duracion']);
        $archivo = trim($_POST['archivo']);
        if ($titulo && $album_id && $duracion && $archivo) {
                $stmt = $conn->prepare('INSERT INTO ldb_canciones (ldb_titulo, ldb_album_id, ldb_duracion, ldb_archivo) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('siss', $titulo, $album_id, $duracion, $archivo);
                $stmt->execute();
                $stmt->close();
                echo json_encode(['ok'=>true]);
        } else {
                echo json_encode(['ok'=>false, 'error'=>'Datos incompletos']);
        }
        exit;
}


echo '<script>
document.addEventListener("DOMContentLoaded", function() {
    var form = document.getElementById("form-agregar-cancion");
    if(form) {
        form.onsubmit = function(e) {
            e.preventDefault();
            var datos = new FormData(form);
            datos.append("ajax_agregar", 1);
            fetch("ldb_includes/ldb_crud.php", {
                method: "POST",
                body: datos
            })
            .then(r => r.json())
            .then(data => {
                if(data.ok) {
                    document.getElementById("ms-agregar-msg").innerHTML = "<span style=\"color:green\">¡Canción agregada!</span>";
                    setTimeout(function(){ location.reload(); }, 700);
                } else {
                    document.getElementById("ms-agregar-msg").innerHTML = "<span style=\"color:red\">Error: " + (data.error||"No se pudo agregar") + "</span>";
                }
            });
        };
    }
});
</script>';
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
