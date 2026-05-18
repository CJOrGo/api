<?php
require_once '../config/cors.php'; //
require_once '../config/database.php'; //
require_once '../config/auth.php'; //

$database = new Database();
$db = $database->getConnection();

// Validar token y obtener ID del usuario autenticado (Evidencia 14)
$usuario_id = validarToken($db); //

try {
    // Solo seleccionamos los contactos del usuario logueado (Seguridad básica)
    $query = "SELECT * FROM contactos WHERE usuario_id = :uid ORDER BY nombre ASC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":uid", $usuario_id);
    $stmt->execute();

    $contactos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Sanitización de salida (Evidencia 13)
    foreach ($contactos as &$c) {
        $c['nombre'] = htmlspecialchars($c['nombre']);
        $c['apellido'] = htmlspecialchars($c['apellido']);
    }

    echo json_encode([
        "success" => true,
        "contactos" => $contactos
    ]);

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}