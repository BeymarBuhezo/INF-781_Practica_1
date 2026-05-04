<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $pass_md5 = md5($password);

    $query = "INSERT INTO users (nombre, email, password) VALUES ('$nombre', '$email', '$pass_md5')";
    
    $result = pg_query($conn, $query);
    if ($result) {
        header("Location: login.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Registro Inseguro</title></head>
<body>
    <h2>Registro de Usuario</h2>
    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre completo" required><br>
        <input type="email" name="email" placeholder="Correo" required><br>
        <input type="password" name="password" placeholder="Contraseña" required><br>
        <button type="submit">Registrarse</button>
    </form>
    <p>¿Ya tienes cuenta? <a href="login.php">Logueate aquí</a></p>
</body>