<?php
/**
 * Controlador del Dashboard
 */

require_once '../app/config/database.php';
require_once '../app/config/config.php';
require_once '../app/models/Task.php';
require_once '../app/models/User.php';

class DashboardController {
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
     * Mostrar dashboard principal
     */
    public function index() {
        requireAuth();
        
        // Obtener estadísticas
        $stmt = $this->taskModel->getAll();
        $allTasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $totalTasks = count($allTasks);
        $completedTasks = count(array_filter($allTasks, function($task) {
            return $task['completada'] == 1;
        }));
        $pendingTasks = $totalTasks - $completedTasks;
        
        $stmtUsers = $this->userModel->getAll();
        $totalUsers = $stmtUsers->rowCount();
        
        // Obtener últimas tareas
        $recentTasks = array_slice($allTasks, 0, 5);
        
        include '../app/views/dashboard/index.php';
    }
}
?>

