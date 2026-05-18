<?php
require_once '../config/cors.php';
require_once '../config/database.php';
require_once '../config/auth.php';

$database = new Database();
$db = $database->getConnection();
$usuario_id = validarToken($db);

$id_contacto = $_GET['id'] ?? null;

if (!$id_contacto) {
    echo json_encode(["success" => false, "message" => "ID de contacto requerido"]);
    exit;
}

try {
    $query = "SELECT * FROM contactos WHERE id = :id AND usuario_id = :uid";
    $stmt = $db->prepare($query);
    $stmt->execute([":id" => $id_contacto, ":uid" => $usuario_id]);

    if ($stmt->rowCount() > 0) {
        $contacto = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "contacto" => $contacto]);
    } else {
        echo json_encode(["success" => false, "message" => "Contacto no encontrado"]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}