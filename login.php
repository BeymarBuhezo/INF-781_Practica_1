<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email' AND password = '" . md5($password) . "'";
    
    $result = pg_query($conn, $query);
    $user = pg_fetch_assoc($result);

    if ($user) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nombre'] = $user['nombre'];
        
        header("Location: index.php");
    } else {
        echo "<p style='color:red;'>Credenciales incorrectas</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Login Inseguro</title></head>
<body>
    <h2>Iniciar Sesión</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Correo" required><br>
        <input type="password" name="password" placeholder="Contraseña" required><br>
        <button type="submit">Entrar</button>
    </form>
    <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
</body>
</html>