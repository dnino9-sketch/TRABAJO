<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Listado de Tareas - Plataforma Educativa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>Listado de Tareas</h2>
  <a href="index.php?action=createTarea" class="btn btn-success mb-3">Crear Nueva Tarea</a>
  <table class="table table-bordered bg-white">
    <thead class="table-dark">
      <tr>
        <th>Título</th>
        <th>Descripción</th>
        <th>Fecha Entrega</th>
        <th>Estado</th>
        <th>Estudiante</th>
        <th>Docente</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($stmt && $stmt->rowCount() > 0): ?>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
          <tr>
            <td><?= htmlspecialchars($row['titulo']) ?></td>
            <td><?= htmlspecialchars($row['descripcion']) ?></td>
            <td><?= htmlspecialchars($row['fecha_entrega']) ?></td>
            <td><?= htmlspecialchars(ucfirst($row['estado'])) ?></td>
            <td><?= htmlspecialchars($row['nombre_estudiante']) ?></td>
            <td><?= htmlspecialchars($row['nombre_docente']) ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="6" class="text-center">No hay tareas para mostrar.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>