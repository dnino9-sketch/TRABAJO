<?php
require_once 'config/database.php';
require_once 'models/Tarea.php';

class TareaController {
    private $db;
    private $tarea;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->tarea = new Tarea($this->db);
    }

    // Mostrar formulario para crear una tarea
    public function createForm($error = null) {
        require 'views/tarea_create.php';
    }

    // Procesar creación de tarea
    public function create() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Recoge los datos del formulario
        $titulo = $_POST['titulo'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $fecha_entrega = $_POST['fecha_entrega'] ?? '';
        $estado = 'pendiente'; // Por defecto
        $id_estudiante = $_POST['id_estudiante'] ?? null;
        $id_docente = $_SESSION['id']; // desde sesión

        // Validaciones simples
        if (empty($titulo) || empty($fecha_entrega) || empty($id_estudiante)) {
            $error = "Por favor, completa todos los campos obligatorios.";
            return $this->createForm($error);
        }

        // Insertar tarea en BD usando modelo Tarea.php
        $this->tarea->titulo = $titulo;
        $this->tarea->descripcion = $descripcion;
        $this->tarea->fecha_entrega = $fecha_entrega;
        $this->tarea->estado = $estado;
        $this->tarea->id_estudiante = $id_estudiante;
        $this->tarea->id_docente = $id_docente;

        if ($this->tarea->create()) {
            header('Location: index.php?action=listTareas');
            exit;
        } else {
            $error = "No se pudo crear la tarea. Intenta de nuevo.";
            $this->createForm($error);
        }
    }
}

    // Listar tareas filtrando según usuario logueado y su rol
    public function listTareas() {
        

        if (!isset($_SESSION['id']) || !isset($_SESSION['rol'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $userId = $_SESSION['id'];
        $userRole = $_SESSION['rol'];

        $stmt = $this->tarea->readAllByUser($userId, $userRole);
        require 'views/tarea_list.php';
    }
}
?>