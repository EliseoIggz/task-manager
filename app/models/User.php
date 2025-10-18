<?php
/**
 * Modelo de Usuario
 */

class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $email;
    public $password;
    public $nombre;
    public $apellidos;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Obtener todos los usuarios
     */
    public function getAll() {
        $query = "SELECT id, email, nombre, apellidos, created_at FROM " . $this->table . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Obtener un usuario por ID
     */
    public function getById($id) {
        $query = "SELECT id, email, nombre, apellidos, created_at FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener usuario por email
     */
    public function getByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crear un nuevo usuario
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " (email, password, nombre, apellidos) VALUES (:email, :password, :nombre, :apellidos)";
        $stmt = $this->conn->prepare($query);

        // Hash del password
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);

        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':apellidos', $this->apellidos);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Actualizar usuario
     */
    public function update() {
        if (!empty($this->password)) {
            $query = "UPDATE " . $this->table . " SET email = :email, password = :password, nombre = :nombre, apellidos = :apellidos WHERE id = :id";
        } else {
            $query = "UPDATE " . $this->table . " SET email = :email, nombre = :nombre, apellidos = :apellidos WHERE id = :id";
        }
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':nombre', $this->nombre);
        $stmt->bindParam(':apellidos', $this->apellidos);
        $stmt->bindParam(':id', $this->id);

        if (!empty($this->password)) {
            $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $hashed_password);
        }

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Eliminar usuario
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

    /**
     * Verificar credenciales de login
     */
    public function login($email, $password) {
        $user = $this->getByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
?>

