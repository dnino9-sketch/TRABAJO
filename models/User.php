<?php
class User {
    private $conn;
    private $table_name = "usuarios";

    public $id;
    public $email;
    public $password;
    public $nombre;
    public $rol;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Método de login (ya existente)
    public function login() {
        $query = "SELECT id, nombre, email, password, rol FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            // Verificar contraseña (asumiendo password_hash en DB)
            if(password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->nombre = $row['nombre'];
                $this->rol = $row['rol'];
                return true;
            }
        }
        return false;
    }

    // Nuevo: Crear usuario con contraseña cifrada
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET nombre = :nombre, email = :email, password = :password, rol = :rol";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":email", $this->email);
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->bindParam(":rol", $this->rol);

        try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            // Manejar error (ejemplo: email duplicado)
            return false;
        }
        return false;
    }

    // Nuevo: Listar todos los usuarios
    public function readAll() {
        $query = "SELECT id, nombre, email, rol FROM " . $this->table_name . " ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Nuevo: Listar usuarios por rol
    public function readByRole($rol) {
        $query = "SELECT id, nombre, email, rol FROM " . $this->table_name . " WHERE rol = :rol ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':rol', $rol);
        $stmt->execute();
        return $stmt;
    }
}
?>