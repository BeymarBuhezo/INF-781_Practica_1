<?php
require_once '../config.php'; // Subimos un nivel para llegar a config


if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


$query = "SELECT * FROM notas WHERE user_id = $user_id ORDER BY created_at DESC";
$result = pg_query($conn, $query);
$notas = pg_fetch_all($result) ?: [];
?>

<!DOCTYPE html>
<html>
<head><title>Mis Notas Inseguras</title></head>
<body>
    <h1>Tus Notas</h1>
    <a href="crear.php">Crear Nueva Nota</a> | <a href="../index.php">Volver al Inicio</a>
    <hr>

    <?php foreach ($notas as $nota): ?>
        <div style="border: 1px solid #ccc; margin-bottom: 10px; padding: 10px;">
            
            <h3><?php echo $nota['titulo']; ?></h3>
            <p><?php echo $nota['contenido']; ?></p>
            
            <a href="editar.php?id=<?php echo $nota['id']; ?>">Editar</a> | 
            <a href="eliminar.php?id=<?php echo $nota['id']; ?>">Eliminar</a>
        </div>
    <?php endforeach; ?>
</body>
</html>