<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];

    
    $query = "UPDATE notas SET titulo = '$titulo', contenido = '$contenido' WHERE id = $id";
    
    $result = pg_query($conn, $query);

    if ($result) {
        header("Location: index.php");
    } else {
        // VULNERABILIDAD 1: Revela errores internos si la consulta falla
        echo "Error al actualizar: " . pg_last_error($conn);
    }
}
?>