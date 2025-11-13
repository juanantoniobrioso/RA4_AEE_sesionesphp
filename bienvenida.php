<?php
session_start();
//Ponemos el huso horario
date_default_timezone_set('GMT + 1');
//verifica si el usuario quiere cerrar sesion
if(!isset($_SESSION['usuario'])){
    header("Location: index.php"); //redirige a la misma pagina
    exit();
}


?>

<h1>Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</h1>
<p>Ahora mismo son las <?php echo date("H:i"); ?></p>