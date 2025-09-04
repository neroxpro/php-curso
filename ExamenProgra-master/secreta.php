<?php
//session_start();
include "menu.php";

date_default_timezone_set('America/Mexico_City');
$hora = intval(date("G"));

# Iniciar sesión para usar $_SESSION


# Y ahora leer si NO hay algo llamado usuario en la sesión,
# usando empty (vacío, ¿está vacío?)
if (empty($_SESSION["usuario"])) {
    # Lo redireccionamos al formulario de inicio de sesión
    echo "<script type='text/javascript'>
    document.location.href = 'formulario.php';
    </script>";
    # Y salimos del script
    exit();
}


?>
<link rel="stylesheet" href="CSS/index.css">

<body> 
<div class="alert alert-success" role="alert" align="middle">
    <div class="row" align="center">
        <div class="col-md-12">
            <h2>
            <?php
            echo "<div>";
            if($hora >=0 && $hora < 12){
                echo "<p>¡Buenos Dias ".$_SESSION['usuario']."!</p>";
            } elseif($hora >= 12 && $hora <= 18){
                echo "<p>¡Buenas Tardes ".$_SESSION['usuario']."!</p>";
            } elseif($hora > 18 && $hora <= 23){
                echo "<p>¡Buenas Noches ".$_SESSION['usuario']."!</p>";
            }
            ?>
            </h2>
            <p>¡Bienvenido! Presiona abajo para continuar:</p>
            <a href="index.php">Inicio</a>
        </div>
        
    
</body>