<?php
/**
 * Controlador de Autenticación
 */

require_once '../app/config/database.php';
require_once '../app/config/config.php';
require_once '../app/models/User.php';

class AuthController {
    private $db;
    private $userModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->userModel = new User($this->db);
    }

    /**
     * Mostrar formulario de login
     */
    public function showLogin() {
        if (isAuthenticated()) {
            header('Location: /task-manager/public/index.php?action=dashboard');
            exit();
        }
        include '../app/views/auth/login.php';
    }

    /**
     * Procesar login
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /task-manager/public/index.php?action=login');
            exit();
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->login($email, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_nombre'] = $user['nombre'];
            $_SESSION['user_apellidos'] = $user['apellidos'];

            header('Location: /task-manager/public/index.php?action=dashboard');
            exit();
        } else {
            $_SESSION['error'] = 'Credenciales incorrectas';
            header('Location: /task-manager/public/index.php?action=login');
            exit();
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout() {
        session_destroy();
        header('Location: /task-manager/public/index.php?action=login');
        exit();
    }
}
?>

