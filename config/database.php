<?php
class Database {
    // Cambia estos valores cuando subas tu proyecto al hosting
    private $host = "127.0.0.1";
    private $db_name = "agenda_db";
    private $username = "root"; // Usuario por defecto en XAMPP/Laragon
    private $password = "";     // Contraseña por defecto en XAMPP (suele estar vacía)
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            // Se establece la conexión con la codificación utf8mb4 para soportar caracteres especiales y emojis
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", $this->username, $this->password);
            
            // Forzar a PDO a lanzar excepciones si hay errores (Evidencia 2)
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Apagar emulación de sentencias preparadas para máxima seguridad contra Inyecciones SQL (Evidencia 3)
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        } catch(PDOException $exception) {
            // Si falla, detenemos todo y respondemos un JSON respetando el contrato
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                "success" => false,
                "message" => "Error de conexión a la base de datos. Detalles para el desarrollador: " . $exception->getMessage()
            ]);
            exit; // Importante: detener la ejecución aquí
        }

        return $this->conn;
    }
}
?>