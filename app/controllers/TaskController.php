<?php
/**
 * Controlador de Tareas
 */

require_once '../app/config/database.php';
require_once '../app/config/config.php';
require_once '../app/models/Task.php';
require_once '../app/models/User.php';

class TaskController {
    private $db;
    private $taskModel;
    private $userModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->taskModel = new Task($this->db);
        $this->userModel = new User($this->db);
    }

    /**
     * Listar todas las tareas
     */
    public function index() {
        requireAuth();
        $stmt = $this->taskModel->getAll();
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Obtener usuarios para el formulario
        $stmtUsers = $this->userModel->getAll();
        $users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);
        
        include '../app/views/tasks/index.php';
    }

    /**
     * Ver detalles de una tarea
     */
    public function view() {
        requireAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /task-manager/public/index.php?action=tasks');
            exit();
        }

        $task = $this->taskModel->getById($id);
        if (!$task) {
            $_SESSION['error'] = 'Tarea no encontrada';
            header('Location: /task-manager/public/index.php?action=tasks');
            exit();
        }

        include '../app/views/tasks/view.php';
    }

    /**
     * Crear tarea (AJAX)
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

            $this->taskModel->user_id = $data['user_id'] ?? '';
            $this->taskModel->nombre = $data['nombre'] ?? '';
            $this->taskModel->descripcion = $data['descripcion'] ?? '';
            $this->taskModel->fecha_inicio = $data['fecha_inicio'] ?? '';
            $this->taskModel->fecha_fin = $data['fecha_fin'] ?? '';
            $this->taskModel->completada = isset($data['completada']) ? $data['completada'] : 0;

            $id = $this->taskModel->create();
            if ($id) {
                echo json_encode(['success' => true, 'message' => 'Tarea creada correctamente', 'id' => $id]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al crear tarea']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Actualizar tarea (AJAX)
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

            $this->taskModel->id = $data['id'] ?? null;
            $this->taskModel->user_id = $data['user_id'] ?? '';
            $this->taskModel->nombre = $data['nombre'] ?? '';
            $this->taskModel->descripcion = $data['descripcion'] ?? '';
            $this->taskModel->fecha_inicio = $data['fecha_inicio'] ?? '';
            $this->taskModel->fecha_fin = $data['fecha_fin'] ?? '';
            $this->taskModel->completada = isset($data['completada']) ? $data['completada'] : 0;

            if ($this->taskModel->update()) {
                echo json_encode(['success' => true, 'message' => 'Tarea actualizada correctamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar tarea']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Eliminar tarea (AJAX)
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

            $this->taskModel->id = $data['id'] ?? null;

            if ($this->taskModel->delete()) {
                echo json_encode(['success' => true, 'message' => 'Tarea eliminada correctamente']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al eliminar tarea']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}
?>

