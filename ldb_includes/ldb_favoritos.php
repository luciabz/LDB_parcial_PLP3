
<?php
// ldb_favoritos.php
// Lógica para agregar/quitar/listar favoritos en la base de datos vía AJAX
require_once 'ldb_conexion.php';

session_start();
// Usar email real si está en sesión, si no, no permitir favoritos
	if (isset($_SESSION['usuario_id']) && is_numeric($_SESSION['usuario_id'])) {
		$usuario_id = intval($_SESSION['usuario_id']);
} else {
	http_response_code(401);
	echo json_encode(['ok'=>false, 'error'=>'Debes suscribirte con tu email para usar favoritos.']);
	exit;
}

$accion = $_POST['accion'] ?? '';
$cancion_id = intval($_POST['cancion_id'] ?? 0);

if ($accion === 'agregar' && $cancion_id) {
	// Evitar duplicados
		$stmt = $conn->prepare("SELECT 1 FROM ldb_favoritos WHERE ldb_cancion_id=? AND ldb_usuario_id=?");
		$stmt->bind_param('ii', $cancion_id, $usuario_id);
	$stmt->execute();
	$stmt->store_result();
	if ($stmt->num_rows === 0) {
			$stmt2 = $conn->prepare("INSERT INTO ldb_favoritos (ldb_cancion_id, ldb_usuario_id) VALUES (?, ?)");
			$stmt2->bind_param('ii', $cancion_id, $usuario_id);
		$stmt2->execute();
		$stmt2->close();
	}
	$stmt->close();
	echo json_encode(['ok'=>true, 'accion'=>'agregar']);
	exit;
}
if ($accion === 'quitar' && $cancion_id) {
		$stmt = $conn->prepare("DELETE FROM ldb_favoritos WHERE ldb_cancion_id=? AND ldb_usuario_id=?");
		$stmt->bind_param('ii', $cancion_id, $usuario_id);
	$stmt->execute();
	$stmt->close();
	echo json_encode(['ok'=>true, 'accion'=>'quitar']);
	exit;
}
if ($accion === 'listar') {
		$stmt = $conn->prepare("SELECT ldb_cancion_id FROM ldb_favoritos WHERE ldb_usuario_id=?");
		$stmt->bind_param('i', $usuario_id);
	$stmt->execute();
	$res = $stmt->get_result();
	$ids = [];
	while ($row = $res->fetch_assoc()) {
		$ids[] = $row['ldb_cancion_id'];
	}
	$stmt->close();
	echo json_encode(['ok'=>true, 'favoritos'=>$ids]);
	exit;
}
// Si no es una acción válida
http_response_code(400);
echo json_encode(['ok'=>false, 'error'=>'Acción inválida']);
?>
