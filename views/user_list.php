<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Usuarios - Plataforma Educativa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>Lista de Usuarios</h2>

  <div class="mb-3">
    <a href="index.php?action=createUser" class="btn btn-success">Registrar Usuario Nuevo</a>
  </div>

  <div class="mb-3">
    <form method="GET" action="index.php" class="d-flex align-items-center gap-2">
      <input type="hidden" name="action" value="listUsers" />
      <label for="rol" class="mb-0">Filtrar por rol:</label>
      <select id="rol" name="rol" class="form-select" style="width: 200px;" onchange="this.form.submit()">
        <option value="">Todos</option>
        <option value="docente" <?= (isset($_GET['rol']) && $_GET['rol'] == 'docente') ? 'selected' : '' ?>>Docente</option>
        <option value="estudiante" <?= (isset($_GET['rol']) && $_GET['rol'] == 'estudiante') ? 'selected' : '' ?>>Estudiante</option>
        <option value="padre" <?= (isset($_GET['rol']) && $_GET['rol'] == 'padre') ? 'selected' : '' ?>>Padre</option>
      </select>
    </form>
  </div>

  <table class="table table-bordered table-hover bg-white">
    <thead class="table-dark">
      <tr>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Rol</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
          <td><?= htmlspecialchars($row['nombre']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars(ucfirst($row['rol'])) ?></td>
        </tr>
      <?php endwhile; ?>
      <?php if ($stmt->rowCount() == 0): ?>
        <tr><td colspan="3" class="text-center">No hay usuarios para mostrar.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>