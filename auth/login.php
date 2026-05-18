<?php
require_once '../config/cors.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (empty($data->nombre_de_usuario) || empty($data->password)) {
    echo json_encode(["success" => false, "message" => "Datos incompletos"]);
    exit;
}

try {
    // 1. Buscar al usuario por su nombre
    $query = "SELECT id, nombre_de_usuario, password, foto FROM usuarios WHERE nombre_de_usuario = :user";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":user", $data->nombre_de_usuario);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Verificar si la contraseña coincide con el hash de la DB
        if (password_verify($data->password, $user['password'])) {
            
            // 3. Generar Token Propietario (Evidencia 5)
            $token = bin2hex(random_bytes(32));
            
            // Definir expiración (Ejemplo: 2 horas desde ahora)
            $expiracion = date('Y-m-d H:i:s', strtotime('+2 hours'));

            // 4. Guardar el token en la base de datos
            $updateQuery = "UPDATE usuarios SET token = :token, token_expiracion = :exp WHERE id = :id";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->bindParam(":token", $token);
            $updateStmt->bindParam(":exp", $expiracion);
            $updateStmt->bindParam(":id", $user['id']);
            $updateStmt->execute();

            // 5. Respuesta exitosa según el Contrato de Comunicación
            echo json_encode([
                "success" => true,
                "token" => $token,
                "usuario" => [
                    "id" => $user['id'],
                    "nombre_de_usuario" => $user['nombre_de_usuario'],
                    "foto" => $user['foto']
                ]
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Contraseña incorrecta"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "El usuario no existe"]);
    }

} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}