<?php
/**
 * Modelo de Tarea
 */

class Task {
    private $conn;
    private $table = 'tasks';

    public $id;
    public $user_id;
    public $nombre;
    public $descripcion;
    public $fecha_inicio;
    public $fecha_fin;
    public $completada;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Obtener todas las tareas
     */
    public function getAll() {
        $query = "SELECT t.*, u.nombre as usuario_nombre, u.apellidos as usuario_apellidos, u.email as usuario_email 
                  FROM " . $this->table . " t 
                  LEFT JOIN users u ON t.user_id = u.id 
                  ORDER BY t.fecha_inicio DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Obtener tareas por usuario
     */
    public function getByUserId($user_id) {
        $query = "SELECT t.*, u.nombre as usuario_nombre, u.apellidos as usuario_apellidos 
                  FROM " . $this->table . " t 
                  LEFT JOIN users u ON t.user_id = u.id 
                  WHERE t.user_id = :user_id 
                  ORDER BY t.fecha_inicio DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Obtener una tarea por ID
     */
    public function getById($id) {
        $query = "SELECT t.*, u.nombre as usuario_nombre, u.apellidos as usuario_apellidos, u.email as usuario_email 
                  FROM " . $this->table . " t 
                  LEFT JOIN users u ON t.user_id = u.id 
                  WHERE t.id = :id 
                  LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crear una nueva tarea
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " (user_id, nombre, descripcion, fecha_inicio, fecha_fin, completada) 
                  VALUES (:user_id, :nombre, :descripcion, :fecha_inicio, :fecha_fin, :completada)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':descripcion', $this->descripcion);
        $stmt->bindParam(':fecha_inicio', $this->fecha_inicio);
        $stmt->bindParam(':fecha_fin', $this->fecha_fin);
        $stmt->bindParam(':completada', $this->completada);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Actualizar tarea
     */
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET user_id = :user_id, nombre = :nombre, descripcion = :descripcion, 
                      fecha_inicio = :fecha_inicio, fecha_fin = :fecha_fin, completada = :completada 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':descripcion', $this->descripcion);
        $stmt->bindParam(':fecha_inicio', $this->fecha_inicio);
        $stmt->bindParam(':fecha_fin', $this->fecha_fin);
        $stmt->bindParam(':completada', $this->completada);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Eliminar tarea
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>

