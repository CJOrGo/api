<?php
require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../config/auth.php';

$database = new Database();
$db = $database->getConnection();

// Validar token y obtener ID del usuario
$usuario_id = validarToken($db);

try {
    $query = "SELECT id, nombre_de_usuario, foto, fecha_registro FROM usuarios WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $usuario_id);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        // Sanitización de salida (Evidencia 13)
        $user['nombre_de_usuario'] = htmlspecialchars($user['nombre_de_usuario']);
        
        echo json_encode([
            "success" => true,
            "usuario" => $user
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Usuario no encontrado"]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}