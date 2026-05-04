<?php
require_once 'config.php';


$query_error = pg_query($conn, "SELECT * FROM tabla_que_no_existe");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Insecure Notes - Inicio</title>
</head>
<body>
    <h1>Bienvenido a Insecure Notes</h1>
    <hr>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <p>Hola, <strong><?php echo $_SESSION['user_nombre']; ?></strong></p>
        <nav>
            <ul>
                <li><a href="perfil.php">Mi Perfil</a></li>
                <li><a href="notas/index.php">Mis Notas</a></li>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    <?php else: ?>
        <p>Parece que no has iniciado sesión.</p>
        <a href="login.php">Iniciar Sesión</a> | 
        <a href="registro.php">Registrarse</a>
    <?php endif; ?>


</body>
</html>