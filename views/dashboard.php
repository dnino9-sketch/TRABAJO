<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard - Plataforma Educativa</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card-header {
      font-weight: bold;
      font-size: 1.2rem;
    }
    .dashboard-links a {
      margin-right: 20px;
      font-weight: 600;
      text-decoration: none;
    }
    .dashboard-links a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">Plataforma Educativa</a>
    <div class="d-flex align-items-center">
      <span class="me-3">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span>
      <a href="index.php?action=logout" class="btn btn-outline-danger btn-sm">Cerrar Sesión</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h1>Dashboard</h1>
  <p>Bienvenido a la plataforma educativa. Desde aquí podrás acceder a tus tareas, calificaciones y mensajes.</p>

  <div class="row mt-4 g-4">

    <div class="col-md-4">
      <div class="card text-bg-primary h-100">
        <div class="card-header">Tareas Pendientes</div>
        <div class="card-body">
          <h2 class="card-title display-4"><?= isset($tareas_pendientes) ? $tareas_pendientes : '0' ?></h2>
          <p class="card-text fs-5">Tareas por entregar esta semana.</p>
          <a href="index.php?action=listTareas" class="btn btn-light btn-sm">Ver Tareas</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-bg-success h-100">
        <div class="card-header">Tareas Entregadas</div>
        <div class="card-body">
          <h2 class="card-title display-4"><?= isset($tareas_entregadas) ? $tareas_entregadas : '0' ?></h2>
          <p class="card-text fs-5">Tareas completadas y calificadas.</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card text-bg-warning h-100">
        <div class="card-header">Próxima Entrega</div>
        <div class="card-body">
          <h3 class="card-title">
            <?= isset($proxima_tarea['dias_restantes']) ? $proxima_tarea['dias_restantes'] . ' días' : 'Sin tareas pendientes' ?>
          </h3>
          <p class="card-text fs-5">
            <?= isset($proxima_tarea['titulo']) ? htmlspecialchars($proxima_tarea['titulo']) : '-' ?>
          </p>
        </div>
      </div>
    </div>

  </div>

  <div class="dashboard-links mt-5">
    <a href="index.php?action=listTareas" class="btn btn-primary btn-lg me-3">Ver mis tareas</a>
    <a href="index.php?action=listCalificaciones" class="btn btn-secondary btn-lg me-3">Ver mis calificaciones</a>
    <a href="index.php?action=listMensajes" class="btn btn-secondary btn-lg">Mis mensajes</a>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>