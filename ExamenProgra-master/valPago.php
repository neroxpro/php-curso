<?php
include_once "menu.php";
 
$_SESSION["pago"] = false;

if(isset($_SESSION["usuario"])){ 
    $numTarjeta = $_POST["inputNumero"];
    $nombre = $_POST["inputNombre"];
    $expiracionY = $_POST["year"];
    $expiracionM = $_POST["mes"];
    $ccv = $_POST["ccv"];
    //variables
    if(isset($numTarjeta, $nombre, $expiracionM, $expiracionY, $ccv)){  
        $_SESSION["pago"] = true;
        echo "<script type='text/javascript'>
        document.location.href = 'index.php';
        </script>";
    } 
} else{
    echo "<script type='text/javascript'>
    document.location.href = 'formulario.php';
    </script>";
}