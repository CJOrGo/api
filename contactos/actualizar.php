<?php
require_once '../config/cors.php'; //
require_once '../config/database.php'; //
require_once '../config/auth.php'; //

$database = new Database();
$db = $database->getConnection();

// 1. Validar token y obtener ID del usuario autenticado (Evidencia 14)
$usuario_id = validarToken($db); //

// 2. Obtener datos mediante $_POST (debido a multipart/form-data para imágenes)
$id_contacto = $_POST['id'] ?? null;
$nombre = $_POST['nombre'] ?? null;
$telefono = $_POST['telefono'] ?? null;

// Validar campos obligatorios según el contrato
if (!$id_contacto || !$nombre || !$telefono) {
    echo json_encode(["success" => false, "message" => "ID, nombre y teléfono son obligatorios"]);
    exit;
}

try {
    // 3. Verificar propiedad del contacto antes de actualizar (Seguridad crítica)
    $checkQuery = "SELECT foto FROM contactos WHERE id = :id AND usuario_id = :uid";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(":id", $id_contacto);
    $checkStmt->bindParam(":uid", $usuario_id);
    $checkStmt->execute();

    if ($checkStmt->rowCount() === 0) {
        echo json_encode(["success" => false, "message" => "Contacto no encontrado o no tienes permiso"]);
        exit;
    }

    $contacto_actual = $checkStmt->fetch(PDO::FETCH_ASSOC);
    $foto_ruta = $contacto_actual['foto'];

    // 4. Manejo de nueva imagen (opcional)
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nombre_foto = time() . "_" . uniqid() . "." . $extension;
        $ruta_destino = "../uploads/contactos/" . $nombre_foto;
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
            $foto_ruta = "uploads/contactos/" . $nombre_foto;
        }
    }

    // 5. Ejecutar actualización con Sentencias Preparadas (Evidencia 3 y 8)
    $query = "UPDATE contactos SET 
                nombre = :nom, 
                apellido = :ape, 
                telefono = :tel, 
                email = :em, 
                direccion = :dir, 
                notas = :not, 
                foto = :fot 
              WHERE id = :id AND usuario_id = :uid";
    
    $stmt = $db->prepare($query);
    $stmt->execute([
        ":nom" => $nombre,
        ":ape" => $_POST['apellido'] ?? null,
        ":tel" => $telefono,
        ":em"  => $_POST['email'] ?? null,
        ":dir" => $_POST['direccion'] ?? null,
        ":not" => $_POST['notas'] ?? null,
        ":fot" => $foto_ruta,
        ":id"  => $id_contacto,
        ":uid" => $usuario_id
    ]);

    echo json_encode([
        "success" => true, 
        "message" => "Contacto actualizado correctamente"
    ]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}