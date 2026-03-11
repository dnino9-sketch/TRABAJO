<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Registrar Usuario - Plataforma Educativa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>Registrar Usuario Nuevo</h2>
  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="POST" action="index.php?action=createUser">
    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre completo</label>
      <input type="text" id="nombre" name="nombre" class="form-control" required />
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Correo electrónico</label>
      <input type="email" id="email" name="email" class="form-control" required />
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Contraseña</label>
      <input type="password" id="password" name="password" class="form-control" required />
    </div>
    <div class="mb-3">
      <label for="rol" class="form-label">Rol</label>
      <select id="rol" name="rol" class="form-select" required>
        <option value="">-- Seleccionar rol --</option>
        <option value="docente">Docente</option>
        <option value="estudiante">Estudiante</option>
        <option value="padre">Padre</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Registrar</button>
    <a href="index.php?action=listUsers" class="btn btn-secondary">Cancelar</a>
  </form>
</div>
</body>
</html>