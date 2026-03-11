<?php
require_once 'config/database.php';

class DashboardController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getDashboardData($docente_id) {
        // Pendientes
        $query = "SELECT COUNT(*) AS total FROM tareas WHERE id_docente = :docente_id AND estado = 'pendiente' AND fecha_entrega BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':docente_id', $docente_id);
        $stmt->execute();
        $pendientes = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        // Entregadas
        $query = "SELECT COUNT(*) AS total FROM tareas WHERE id_docente = :docente_id AND estado = 'calificada'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':docente_id', $docente_id);
        $stmt->execute();
        $entregadas = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        // Próxima tarea
        $query = "SELECT titulo, fecha_entrega, DATEDIFF(fecha_entrega, CURDATE()) as dias_restantes 
                  FROM tareas WHERE id_docente = :docente_id AND estado = 'pendiente' AND fecha_entrega >= CURDATE()
                  ORDER BY fecha_entrega ASC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':docente_id', $docente_id);
        $stmt->execute();
        $proxima = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'pendientes' => $pendientes,
            'entregadas' => $entregadas,
            'proxima' => $proxima
        ];
    }
}