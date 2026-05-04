<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }


$id = $_GET['id'];
$query = "SELECT * FROM notas WHERE id = $id";
$result = pg_query($conn, $query);
$nota = pg_fetch_assoc($result);

if (!$nota) {
    die("Nota no encontrada.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head><title>Editar Nota</title></head>
<body>
    <h2>Editar Nota</h2>
    <form action="actualizar.php" method="POST">
        
        <input type="hidden" name="id" value="<?php echo $nota['id']; ?>">
        
        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?php echo $nota['titulo']; ?>" style="width: 300px;"><br><br>
        
        <label>Contenido:</label><br>
        <textarea name="contenido" rows="5" style="width: 300px;"><?php echo $nota['contenido']; ?></textarea><br><br>
        
        <button type="submit">Actualizar Nota</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>