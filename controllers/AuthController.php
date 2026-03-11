<?php


require_once 'config/database.php';
require_once 'models/User.php';

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->user->email = $_POST['email'];
            $this->user->password = $_POST['password'];

            if ($this->user->login()) {
    $_SESSION['id'] = $this->user->id;
    $_SESSION['nombre'] = $this->user->nombre;
    $_SESSION['rol'] = $this->user->rol;  // Sin espacios en clave
    header("Location: index.php?action=dashboard");
    exit();
} else {
                $error = "Correo o contraseña incorrectos";
                require 'views/login.php';
            }
        } else {
            require 'views/login.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }

    public function dashboard() {
        // Solo usuarios logueados
        if (!isset($_SESSION['id'])) {
            header("Location: index.php?action=login");
            exit();
        }
        require 'views/dashboard.php';
    }
}
?>