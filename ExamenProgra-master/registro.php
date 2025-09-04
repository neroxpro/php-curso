<?php
include_once "menu.php";
$documento= "usuarios.txt";
if(isset($_POST['nombres']) && $_POST['correo'] && $_POST['usuario'] && $_POST['palabra_secreta']){
    $open = fopen($documento,"a+");
    $nombres = $_POST['nombres'];
    $nombres = str_replace(' ','_', $nombres);
    $examen = false;
    $string = $_POST['usuario'].' '.$_POST['palabra_secreta'].' '.$nombres.' '.$_POST['correo']. ' '.$_POST['wxamen'].PHP_EOL;
    fwrite($open,$string);//escribir al usuarios.txt
    fclose($open); //cerrar 
    echo "<script type='text/javascript'>
    document.location.href = 'formulario.php';
    </script>";
}



?>