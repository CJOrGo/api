<?php
// Este archivo lo incluirás en index.php, crear.php, etc.
function validarToken($db) {
    $headers = getallheaders();

    if (!isset($headers['Authorization'])) {
        echo json_encode(["success" => false, "message" => "Token requerido"]);
        exit;
    }

    $token = str_replace('Bearer ', '', $headers['Authorization']);

    $query = "SELECT id FROM usuarios WHERE token = :token AND token_expiracion > NOW()";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":token", $token);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user['id']; // Retornamos el ID del usuario dueño del token
    } else {
        echo json_encode(["success" => false, "message" => "Token inválido o expirado"]);
        exit;
    }
}