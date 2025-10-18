<?php
// API REST para integración externa

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Manejar peticiones OPTIONS para CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../app/config/database.php';
require_once '../app/models/User.php';
require_once '../app/models/Task.php';

// Iniciar sesión
session_start();

// Obtener el método y la ruta
$method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];

// Parsear la ruta
$uri_parts = explode('/', trim(parse_url($request_uri, PHP_URL_PATH), '/'));
$api_index = array_search('api', $uri_parts);

if ($api_index === false) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Endpoint no encontrado']);
    exit();
}

// Obtener el endpoint y parámetros
$endpoint = $uri_parts[$api_index + 1] ?? '';
$resource_id = $uri_parts[$api_index + 2] ?? null;

// Conectar a la base de datos
$database = new Database();
$db = $database->getConnection();

//Verificar autenticación básica

function isApiAuthenticated() {
    return isset($_SESSION['api_user_id']) || isset($_SESSION['user_id']);
}

// POST /api/login - Login de usuario

if ($endpoint === 'login' && $method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    $userModel = new User($db);
    $user = $userModel->login($email, $password);

    if ($user) {
        $_SESSION['api_user_id'] = $user['id'];
        $_SESSION['api_user_email'] = $user['email'];
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Login exitoso',
            'data' => [
                'id' => $user['id'],
                'email' => $user['email'],
                'nombre' => $user['nombre'],
                'apellidos' => $user['apellidos']
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas']);
    }
    exit();
}

// Verificar autenticación para el resto de endpoints
if (!isApiAuthenticated()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'No autorizado. Debe iniciar sesión primero.']);
    exit();
}

// GET /api/users - Listar usuarios

if ($endpoint === 'users' && $method === 'GET' && !$resource_id) {
    $userModel = new User($db);
    $stmt = $userModel->getAll();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $users
    ]);
    exit();
}

// GET /api/tasks - Listar todas las tareas

if ($endpoint === 'tasks' && $method === 'GET' && !$resource_id) {
    $taskModel = new Task($db);
    $stmt = $taskModel->getAll();
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $tasks
    ]);
    exit();
}

// GET /api/tasks/{id} - Obtener una tarea específica

if ($endpoint === 'tasks' && $method === 'GET' && $resource_id) {
    $taskModel = new Task($db);
    $task = $taskModel->getById($resource_id);
    
    if ($task) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $task
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Tarea no encontrada']);
    }
    exit();
}

// POST /api/tasks - Crear nueva tarea

if ($endpoint === 'tasks' && $method === 'POST' && !$resource_id) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $taskModel = new Task($db);
    $taskModel->user_id = $data['user_id'] ?? '';
    $taskModel->nombre = $data['nombre'] ?? '';
    $taskModel->descripcion = $data['descripcion'] ?? '';
    $taskModel->fecha_inicio = $data['fecha_inicio'] ?? '';
    $taskModel->fecha_fin = $data['fecha_fin'] ?? '';
    $taskModel->completada = isset($data['completada']) ? $data['completada'] : 0;
    
    $id = $taskModel->create();
    if ($id) {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Tarea creada correctamente',
            'data' => ['id' => $id]
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al crear tarea']);
    }
    exit();
}

// PUT /api/tasks/{id} - Actualizar una tarea
if ($endpoint === 'tasks' && $method === 'PUT' && $resource_id) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $taskModel = new Task($db);
    $taskModel->id = $resource_id;
    $taskModel->user_id = $data['user_id'] ?? '';
    $taskModel->nombre = $data['nombre'] ?? '';
    $taskModel->descripcion = $data['descripcion'] ?? '';
    $taskModel->fecha_inicio = $data['fecha_inicio'] ?? '';
    $taskModel->fecha_fin = $data['fecha_fin'] ?? '';
    $taskModel->completada = isset($data['completada']) ? $data['completada'] : 0;
    
    if ($taskModel->update()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Tarea actualizada correctamente'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al actualizar tarea']);
    }
    exit();
}

// DELETE /api/tasks/{id} - Eliminar una tarea

if ($endpoint === 'tasks' && $method === 'DELETE' && $resource_id) {
    $taskModel = new Task($db);
    $taskModel->id = $resource_id;
    
    if ($taskModel->delete()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Tarea eliminada correctamente'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al eliminar tarea']);
    }
    exit();
}

// Endpoint no encontrado

http_response_code(404);
echo json_encode(['success' => false, 'message' => 'Endpoint no encontrado']);
?>

