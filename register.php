<?php
// register.php
// Endpoint para registrar un nuevo usuario.

// 1. Incluir el archivo de configuración de la base de datos
require 'config.php';

// 2. Obtener los datos de entrada (desde el cuerpo de la solicitud JSON)
// Usamos file_get_contents('php://input') para leer el JSON enviado en el POST
$datos = json_decode(file_get_contents('php://input'), true);

// 3. Validar los datos de entrada
// Comprobamos si 'usuario' y 'contraseña' existen y no están vacíos
if (empty($datos['usuario']) || empty($datos['contraseña'])) {
    // Si faltan datos, devolvemos un error 400 (Bad Request)
    http_response_code(400);
    echo json_encode(['error' => 'Usuario y contraseña son requeridos.']);
    exit;
}

// 4. Asignar variables
$usuario = $datos['usuario'];
// ¡¡IMPORTANTE!! Hashear la contraseña antes de guardarla
// Usamos password_hash() para crear un hash seguro de la contraseña.
$contrasena_hash = password_hash($datos['contraseña'], PASSWORD_DEFAULT);

// 5. Preparar la consulta SQL (Usando sentencias preparadas para evitar Inyección SQL)
$sql = "INSERT INTO usuarios (usuario, contraseña) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);

// 6. Ejecutar la consulta
try {
    // Ejecutamos la inserción pasando los valores de forma segura
    $stmt->execute([$usuario, $contrasena_hash]);
    
    // 7. Enviar respuesta de éxito
    http_response_code(201); // 201 Created
    echo json_encode(['mensaje' => 'Usuario registrado exitosamente.']);

} catch (\PDOException $e) {
    // Manejar errores (por ejemplo, si el usuario ya existe)
    if ($e->getCode() == 23000) { // Código de error para violación de constraint (ej. UNIQUE)
        http_response_code(409); // 409 Conflict
        echo json_encode(['error' => 'El nombre de usuario ya existe.']);
    } else {
        // Otro error de base de datos
        http_response_code(500);
        echo json_encode(['error' => 'Error al registrar el usuario: ' . $e->getMessage()]);
    }
}
?>