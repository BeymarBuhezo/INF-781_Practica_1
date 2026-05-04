<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<body>
    <h1>Perfil de Usuario</h1>
    <p><strong>Nombre:</strong> <?php echo $_SESSION['user_nombre']; ?></p>
    <p><strong>ID de Sesión (PHPSESSID):</strong> <?php echo session_id(); ?></p>
    <a href="index.php">Volver</a>
</body>
</html>