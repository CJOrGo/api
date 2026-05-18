<?php
// Permitir peticiones desde cualquier origen (útil para la compatibilidad entre equipos)
header("Access-Control-Allow-Origin: *");

// Permitir los métodos HTTP que vas a utilizar
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Permitir los headers específicos, especialmente 'Authorization' para el Token
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Si la petición es de tipo OPTIONS (pre-flight de los navegadores), terminamos aquí devolviendo 200 OK
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}
?>