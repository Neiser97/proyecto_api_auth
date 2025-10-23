<?php
// login.php
// Endpoint para autenticar (iniciar sesión) un usuario.

// 1. Incluir el archivo de configuración de la base de datos
require 'config.php';

// 2. Obtener los datos de entrada (JSON)
$datos = json_decode(file_get_contents('php://input'), true);

// 3. Validar los datos de entrada
if (empty($datos['usuario']) || empty($datos['contraseña'])) { // <<-- ¡CORREGIDO!
    http_response_code(400);
    echo json_encode(['error' => 'Usuario y contraseña son requeridos.']);
    exit;
}

// 4. Asignar variables
$usuario = $datos['usuario'];
$contrasena_recibida = $datos['contraseña']; // <<-- ¡CORREGIDO!
// Contraseña en texto plano del usuario

// 5. Preparar la consulta SQL para buscar al usuario
// Seleccionamos la columna 'contraseña' (con ñ)
$sql = "SELECT contraseña FROM usuarios WHERE usuario = ?"; // <<-- ¡CORREGIDO!
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario]);

// 6. Obtener el usuario
$user = $stmt->fetch();

// 7. Verificar al usuario y la contraseña
if ($user && password_verify($contrasena_recibida, $user['contraseña'])) { // <<-- ¡CORREGIDO!
    
    // Cumplimos con el requisito: Mensaje de autenticación satisfactoria
    http_response_code(200); // 200 OK
    echo json_encode(['mensaje' => 'Autenticación satisfactoria']);

} else {
    // Fracaso. O el usuario no existe o la contraseña es incorrecta
    
    // Cumplimos con el requisito: Error en la autenticación
    http_response_code(401); // 401 Unauthorized
    echo json_encode(['error' => 'Error en la autenticación']);
}
?>