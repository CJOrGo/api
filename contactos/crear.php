<?php
require_once '../config/cors.php'; //
require_once '../config/database.php'; //
require_once '../config/auth.php'; //

$database = new Database();
$db = $database->getConnection();
$usuario_id = validarToken($db); //

// Los campos obligatorios según el contrato
$nombre = $_POST['nombre'] ?? null;
$telefono = $_POST['telefono'] ?? null;

if (!$nombre || !$telefono) {
    echo json_encode(["success" => false, "message" => "Nombre y teléfono son obligatorios"]);
    exit;
}

// Manejo de la Imagen (Evidencia 11)
$foto_ruta = "uploads/contactos/default.png";
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $nombre_foto = time() . "_" . uniqid() . "." . $extension;
    $ruta_destino = "../uploads/contactos/" . $nombre_foto;
    
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
        $foto_ruta = "uploads/contactos/" . $nombre_foto;
    }
}

try {
    $query = "INSERT INTO contactos (usuario_id, nombre, apellido, telefono, email, direccion, notas, foto) 
              VALUES (:uid, :nom, :ape, :tel, :em, :dir, :not, :fot)";
    
    $stmt = $db->prepare($query); //
    $stmt->execute([
        ":uid" => $usuario_id,
        ":nom" => $nombre,
        ":ape" => $_POST['apellido'] ?? null,
        ":tel" => $telefono,
        ":em"  => $_POST['email'] ?? null,
        ":dir" => $_POST['direccion'] ?? null,
        ":not" => $_POST['notas'] ?? null,
        ":fot" => $foto_ruta
    ]);

    echo json_encode(["success" => true, "message" => "Contacto creado correctamente"]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}