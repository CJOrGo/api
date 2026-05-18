<?php
// 1. Incluir configuraciones obligatorias
require_once '../config/cors.php';
require_once '../config/database.php';

// 2. Obtener conexión
$database = new Database();
$db = $database->getConnection();

// 3. Leer los datos recibidos (JSON)
$data = json_decode(file_get_contents("php://input"));

// 4. Validación básica de campos obligatorios
if (empty($data->nombre_de_usuario) || empty($data->password)) {
    http_response_code(400);
    echo json_encode([
        "success" => false, 
        "message" => "Nombre de usuario y contraseña son obligatorios"
    ]);
    exit;
}

try {
    // 5. Verificar si el usuario ya existe (Evidencia de seguridad)
    $checkQuery = "SELECT id FROM usuarios WHERE nombre_de_usuario = :user";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(":user", $data->nombre_de_usuario);
    $checkStmt->execute();

    if ($checkStmt->rowCount() > 0) {
        echo json_encode(["success" => false, "message" => "El nombre de usuario ya está en uso"]);
        exit;
    }

    // 6. Preparar la inserción (Evidencia 3: Sentencias Preparadas)
    $query = "INSERT INTO usuarios (nombre_de_usuario, password, foto) 
              VALUES (:user, :pass, :foto)";
    
    $stmt = $db->prepare($query);

    // 7. Hash de la contraseña (Seguridad obligatoria)
    $password_hashed = password_hash($data->password, PASSWORD_BCRYPT);
    
    // Foto por defecto o nula
    $foto_default = "uploads/usuarios/default.png";

    // 8. Vincular parámetros y ejecutar
    $stmt->bindParam(":user", $data->nombre_de_usuario);
    $stmt->bindParam(":pass", $password_hashed);
    $stmt->bindParam(":foto", $foto_default);

    if ($stmt->execute()) {
        // Respuesta exitosa (Contrato de comunicación)
        echo json_encode([
            "success" => true,
            "message" => "Usuario registrado exitosamente"
        ]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error interno en el servidor: " . $e->getMessage()
    ]);
}
?>