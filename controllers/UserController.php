<?php
require_once 'config/database.php';
require_once 'models/User.php';

class UserController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    // Mostrar formulario para crear usuario
    public function createForm($error=null) {
        require 'views/user_create.php';
    }

    // Procesar creación de usuario
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->user->nombre = $_POST['nombre'] ?? '';
            $this->user->email = $_POST['email'] ?? '';
            $this->user->password = $_POST['password'] ?? '';
            $this->user->rol = $_POST['rol'] ?? '';

            if ($this->user->create()) {
                header('Location: index.php?action=listUsers');
                exit;
            } else {
                $error = "Error: El correo ya está registrado u otro problema.";
                $this->createForm($error);
            }
        }
    }

    // Listar usuarios (opcional con filtro por rol)
    public function listUsers() {
        $rol = $_GET['rol'] ?? null;

        if ($rol) {
            $stmt = $this->user->readByRole($rol);
        } else {
            $stmt = $this->user->readAll();
        }

        require 'views/user_list.php';
    }
}
?>