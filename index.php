<?php
session_start();

require_once 'controllers/AuthController.php';
require_once 'controllers/UserController.php';
require_once 'controllers/TareaController.php';
require_once 'config/database.php';

// Inicializa los controladores
$auth = new AuthController();
$userCtrl = new UserController();
$tareaCtrl = new TareaController();

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'login':
        // Si es POST procesa login, si no muestra login
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->login();
        } else {
            $auth->login();
        }
        break;
        
    case 'createTarea':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tareaCtrl->create();
        } else {
            $tareaCtrl->createForm();
        }
        break;

    case 'logout':
        $auth->logout();
        break;

    case 'dashboard':
    if (!isset($_SESSION['id'])) {
        header('Location: index.php?action=login');
        exit();
    }

    $database = new Database();
    $conn = $database->getConnection();

    $usuario_id = $_SESSION['id'];
    $rol = $_SESSION['rol'];

    // Definir columna para filtro según rol
    if ($rol === 'docente') {
        $columnaFiltro = 'id_docente';
    } elseif ($rol === 'estudiante') {
        $columnaFiltro = 'id_estudiante';
    } else {
        $columnaFiltro = '';
    }

    if (!empty($columnaFiltro)) {
        // Contar tareas pendientes
        $queryPendientes = "SELECT COUNT(*) AS total FROM tareas WHERE $columnaFiltro = :usuario_id AND estado = 'pendiente' AND fecha_entrega >= CURDATE()";
        $stmt = $conn->prepare($queryPendientes);
        $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmt->execute();
        $tareas_pendientes = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        // Contar tareas entregadas/calificadas con JOIN a calificaciones
        $queryEntregadas = "
            SELECT COUNT(DISTINCT t.id) AS total 
            FROM tareas t
            INNER JOIN calificaciones c ON t.id = c.id_tarea
            WHERE t.$columnaFiltro = :usuario_id
        ";
        $stmt = $conn->prepare($queryEntregadas);
        $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmt->execute();
        $tareas_entregadas = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        // Obtener próxima tarea pendiente
        $queryProxima = "SELECT titulo, fecha_entrega, DATEDIFF(fecha_entrega, CURDATE()) AS dias_restantes 
                         FROM tareas WHERE $columnaFiltro = :usuario_id AND estado = 'pendiente' AND fecha_entrega >= CURDATE() 
                         ORDER BY fecha_entrega ASC LIMIT 1";
        $stmt = $conn->prepare($queryProxima);
        $stmt->bindParam(':usuario_id', $usuario_id, PDO::PARAM_INT);
        $stmt->execute();
        $proxima_tarea = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $tareas_pendientes = 0;
        $tareas_entregadas = 0;
        $proxima_tarea = null;
    }

    require 'views/dashboard.php';
    break;

    case 'listTareas':
        if (!isset($_SESSION['id'])) {
            header('Location: index.php?action=login');
            exit();
        }

        $usuario_id = $_SESSION['id'];
        $rol = $_SESSION['rol'];

        $database = new Database();
        $conn = $database->getConnection();

        $query = "SELECT t.*, u_est.nombre AS nombre_estudiante, u_doc.nombre AS nombre_docente FROM tareas t
                  LEFT JOIN usuarios u_est ON t.id_estudiante = u_est.id
                  LEFT JOIN usuarios u_doc ON t.id_docente = u_doc.id";

        $params = [];

        if ($rol === 'docente') {
            $query .= " WHERE t.id_docente = :usuario_id";
            $params[':usuario_id'] = $usuario_id;
        } elseif ($rol === 'estudiante') {
            $query .= " WHERE t.id_estudiante = :usuario_id";
            $params[':usuario_id'] = $usuario_id;
        } else {
            $query .= " WHERE 1=0"; // No mostrar tareas para otros roles
        }

        $query .= " ORDER BY t.fecha_entrega ASC";

        $stmt = $conn->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();

        require 'views/tarea_list.php';
        break;

    case 'createUser':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userCtrl->create();
        } else {
            $userCtrl->createForm();
        }
        break;

    case 'listUsers':
        $userCtrl->listUsers();
        break;

    default:
        $auth->login();
        break;
}
?>