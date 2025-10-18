<?php
/**
 * Front Controller - Punto de entrada principal
 */

require_once '../app/config/config.php';

// Obtener la acción solicitada
$action = $_GET['action'] ?? 'login';

// Enrutador simple
switch ($action) {
    // Autenticación
    case 'login':
        require_once '../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->showLogin();
        break;
    
    case 'do_login':
        require_once '../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
    
    case 'logout':
        require_once '../app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
    
    // Dashboard
    case 'dashboard':
        require_once '../app/controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
    
    // Usuarios
    case 'users':
        require_once '../app/controllers/UserController.php';
        $controller = new UserController();
        $controller->index();
        break;
    
    case 'users_view':
        require_once '../app/controllers/UserController.php';
        $controller = new UserController();
        $controller->view();
        break;
    
    case 'users_create':
        require_once '../app/controllers/UserController.php';
        $controller = new UserController();
        $controller->create();
        break;
    
    case 'users_update':
        require_once '../app/controllers/UserController.php';
        $controller = new UserController();
        $controller->update();
        break;
    
    case 'users_delete':
        require_once '../app/controllers/UserController.php';
        $controller = new UserController();
        $controller->delete();
        break;
    
    // Tareas
    case 'tasks':
        require_once '../app/controllers/TaskController.php';
        $controller = new TaskController();
        $controller->index();
        break;
    
    case 'tasks_view':
        require_once '../app/controllers/TaskController.php';
        $controller = new TaskController();
        $controller->view();
        break;
    
    case 'tasks_create':
        require_once '../app/controllers/TaskController.php';
        $controller = new TaskController();
        $controller->create();
        break;
    
    case 'tasks_update':
        require_once '../app/controllers/TaskController.php';
        $controller = new TaskController();
        $controller->update();
        break;
    
    case 'tasks_delete':
        require_once '../app/controllers/TaskController.php';
        $controller = new TaskController();
        $controller->delete();
        break;
    
    // Ruta por defecto
    default:
        header('Location: /task-manager/public/index.php?action=login');
        break;
}
?>

