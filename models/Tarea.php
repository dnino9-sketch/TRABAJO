<?php
class Tarea {
    private $conn;
    private $table_name = "tareas";

    public $id;
    public $titulo;
    public $descripcion;
    public $fecha_entrega;
    public $estado;
    public $id_estudiante;
    public $id_docente;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear nueva tarea
    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                SET titulo=:titulo, descripcion=:descripcion, fecha_entrega=:fecha_entrega, 
                    estado=:estado, id_estudiante=:id_estudiante, id_docente=:id_docente";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':titulo', $this->titulo);
        $stmt->bindParam(':descripcion', $this->descripcion);
        $stmt->bindParam(':fecha_entrega', $this->fecha_entrega);
        $stmt->bindParam(':estado', $this->estado);
        $stmt->bindParam(':id_estudiante', $this->id_estudiante);
        $stmt->bindParam(':id_docente', $this->id_docente);

        return $stmt->execute();
    }

    // Leer todas las tareas (o filtrar por estudiante/docente)
    public function readAllByUser($userId, $userRole) {
    $query = "SELECT t.*, 
                     ue.nombre AS nombre_estudiante, 
                     ud.nombre AS nombre_docente
              FROM " . $this->table_name . " t
              JOIN usuarios ue ON t.id_estudiante = ue.id
              JOIN usuarios ud ON t.id_docente = ud.id
              WHERE ";

    if ($userRole == 'estudiante') {
        $query .= " t.id_estudiante = :userId";
    } elseif ($userRole == 'docente') {
        $query .= " t.id_docente = :userId";
    } else {
        // Por defecto ningún filtro (o ajustar según rol)
        $query .= " 1=0"; // no muestra tareas para otros roles
    }
    $query .= " ORDER BY t.fecha_entrega ASC";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':userId', $userId);
    $stmt->execute();
    return $stmt;
}

    // Actualizar estado de la tarea
    public function updateEstado() {
        $query = "UPDATE " . $this->table_name . " SET estado = :estado WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':estado', $this->estado);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }
}
?>