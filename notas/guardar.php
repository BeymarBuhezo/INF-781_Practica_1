<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO notas (titulo, contenido, user_id) 
                VALUES ('$titulo', '$contenido', $user_id)";
    
    $result = pg_query($conn, $query);
    if ($result) {
        header("Location: index.php");
    } else {
        echo "Error al guardar: " . pg_last_error($conn);
    }
}
?>