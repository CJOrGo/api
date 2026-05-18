<?php
require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../config/auth.php';

$database = new Database();
$db = $database->getConnection();
$usuario_id = validarToken($db);

try {
    // Eliminamos el token de la base de datos para invalidarlo
    $query = "UPDATE usuarios SET token = NULL, token_expiracion = NULL WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $usuario_id);
    
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Sesión cerrada correctamente"]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}