<?php
require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../config/auth.php';

$database = new Database();
$db = $database->getConnection();
$usuario_id = validarToken($db);

$nombre = $_POST['nombre_de_usuario'] ?? null;

if (!$nombre) {
    echo json_encode(["success" => false, "message" => "Nombre de usuario requerido"]);
    exit;
}

try {
    // Obtener foto actual para mantenerla si no se sube una nueva
    $queryFoto = "SELECT foto FROM usuarios WHERE id = :id";
    $stmtFoto = $db->prepare($queryFoto);
    $stmtFoto->execute([":id" => $usuario_id]);
    $resFoto = $stmtFoto->fetch(PDO::FETCH_ASSOC);
    $foto_ruta = $resFoto['foto'];

    // Manejo de la Imagen de Usuario (Evidencia 10)
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nombre_foto = "user_" . $usuario_id . "_" . time() . "." . $extension;
        $ruta_destino = "../uploads/usuarios/" . $nombre_foto;
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
            $foto_ruta = "uploads/usuarios/" . $nombre_foto;
        }
    }

    $query = "UPDATE usuarios SET nombre_de_usuario = :nom, foto = :fot WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->execute([
        ":nom" => $nombre,
        ":fot" => $foto_ruta,
        ":id" => $usuario_id
    ]);

    echo json_encode(["success" => true, "message" => "Perfil actualizado"]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}