<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Tarea - Plataforma Educativa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Crear Nueva Tarea</h2>
<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<form method="POST" action="index.php?action=createTarea">
  <div class="mb-3">
    <label for="titulo" class="form-label">Título</label>
    <input type="text" id="titulo" name="titulo" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="descripcion" class="form-label">Descripción</label>
    <textarea id="descripcion" name="descripcion" class="form-control" rows="4"></textarea>
  </div>
  <div class="mb-3">
    <label for="fecha_entrega" class="form-label">Fecha de Entrega</label>
    <input type="date" id="fecha_entrega" name="fecha_entrega" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="id_estudiante" class="form-label">ID Estudiante</label>
    <input type="number" id="id_estudiante" name="id_estudiante" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="id_docente" class="form-label">ID Docente</label>
    <input type="number" id="id_docente" name="id_docente" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Crear Tarea</button>
  <a href="index.php?action=listTareas" class="btn btn-secondary">Cancelar</a>
</form>
</div>
</body>
</html>