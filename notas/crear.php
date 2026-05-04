<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); }
?>

<!DOCTYPE html>
<html>
<head><title>Crear Nota</title></head>
<body>
    <h2>Nueva Nota</h2>
    <form action="guardar.php" method="POST">
        <input type="text" name="titulo" placeholder="Título de la nota" style="width: 300px;"><br><br>
        <textarea name="contenido" placeholder="Contenido de la nota" rows="5" style="width: 300px;"></textarea><br><br>
        <button type="submit">Guardar Nota</button>
    </form>
</body>
</html>