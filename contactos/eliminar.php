<?php
require_once '../config/cors.php'; //
require_once '../config/database.php'; //
require_once '../config/auth.php'; //

$database = new Database();
$db = $database->getConnection();
$usuario_id = validarToken($db); //

$data = json_decode(file_get_contents("php://input"));
$id_contacto = $data->id ?? null;

if (!$id_contacto) {
    echo json_encode(["success" => false, "message" => "ID de contacto requerido"]);
    exit;
}

try {
    // Verificamos que el contacto pertenezca al usuario logueado antes de eliminar
    $query = "DELETE FROM contactos WHERE id = :id AND usuario_id = :uid";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $id_contacto);
    $stmt->bindParam(":uid", $usuario_id);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo json_encode(["success" => true, "message" => "Contacto eliminado"]);
    } else {
        echo json_encode(["success" => false, "message" => "No se encontró el contacto o no tienes permiso"]);
    }

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}