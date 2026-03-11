<?php
$clave_plana = 'micontraseña123';  // Cambia aquí la contraseña que quieres cifrar
$hash = password_hash($clave_plana, PASSWORD_DEFAULT);
echo "Contraseña original: " . $clave_plana . "<br>";
echo "Contraseña cifrada: " . $hash;
?>