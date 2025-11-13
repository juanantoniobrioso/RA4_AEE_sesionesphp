<?php
session_start();

//verifica si se envio un formulario para iniciar sesion
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nombre'])){
    $_SESSION['usuario'] = $_POST['nombre'];
    $_SESSION['password'] = $_POST['password'];
    $_SESSION['logado'] = 1;
}else{
    $_SESSION['logado'] = 0;
}
//verifica si el usuario quiere cerrar sesion
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php"); //redirige a la misma pagina
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Sesiones PHP</title>
    </head>
    <body>
        <?php if (isset($_SESSION['usuario'])): ?>
            <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>! <?php echo htmlspecialchars($_SESSION['logado']); ?>!</h1>
            <?php header("Location: bienvenida.php");
            exit(); ?>
            <p>Esta sesión esta activa y almacena la informacion</p>
            <a href="?logout-true">Cerrar sesion</a>
        <?php else: ?>
            <h1>No hay sesion activa: Variante logao: <?php echo htmlspecialchars($_SESSION['logado']); ?></h1>
            <h1>No hay una sesión activa</h1>
            <form method="post" action="sesion.php">
                <label for="nombre">Introduce tu nombre:</label>
                <input type="text" id="nombre" name="nombre" required>
                <label for="password">Introduce tu contraseña:</label>
                <input type="text" id="password" name="password" required>
                <button type="submit">Iniciar sesión</button>
            </form>
        <?php endif; ?>
    </body>
</html>