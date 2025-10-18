<?php
/**
 * Controlador de Usuarios
 */

require_once '../app/config/database.php';
require_once '../app/config/config.php';
require_once '../app/models/User.php';

class UserController {
    private $db;
    private $userModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->userModel = new User($this->db);
    }

    /**
     * Listar todos los usuarios
     */
    public function index() {
        requireAuth();
        $stmt = $this->userModel->getAll();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include '../app/views/users/index.php';
    }

    /**
     * Ver detalles de un usuario
     */
    public function view() {
        requireAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /task-manager/public/index.php?action=users');
            exit();
        }

        $user = $this->userModel->getById($id);
        if (!$user) {
            $_SESSION['error'] = 'Usuario no encontrado';
            header('Location: /task-manager/public/index.php?action=users');
            exit();
        }

        include '../app/views/users/view.php';
    }

    /**
     * Crear usuario (AJAX)
     */
    public function create() {
        requireAuth();
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit();
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$data) {
                echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
                exit();
            }

            $this->userModel->email = $data['email'] ?? '';
            $this->userModel->password = $data['password'] ?? '';
            $this->userModel->nombre = $data['nombre'] ?? '';
            $this->userModel->apellidos = $data['apellidos'] ?? '';

            if ($this->userModel->create()) {
                echo json_encode(['success' => true, 'message' => 'Usuario creado correctamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear usuario']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Actualizar usuario (AJAX)
     */
    public function update() {
        requireAuth();
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit();
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$data) {
                echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
                exit();
            }

            $this->userModel->id = $data['id'] ?? null;
            $this->userModel->email = $data['email'] ?? '';
            $this->userModel->password = $data['password'] ?? '';
            $this->userModel->nombre = $data['nombre'] ?? '';
            $this->userModel->apellidos = $data['apellidos'] ?? '';

            if ($this->userModel->update()) {
                echo json_encode(['success' => true, 'message' => 'Usuario actualizado correctamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar usuario']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Eliminar usuario (AJAX)
     */
    public function delete() {
        requireAuth();
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit();
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            if (!$data) {
                echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
                exit();
            }

            $this->userModel->id = $data['id'] ?? null;

            if ($this->userModel->delete()) {
                echo json_encode(['success' => true, 'message' => 'Usuario eliminado correctamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar usuario']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}
?>

