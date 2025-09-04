<?php
//session_start();
include_once "menu.php";
if( !headers_sent() && '' == session_id() ) {
    session_start();
  }
?>
<link rel="stylesheet" href="CSS/index.css">
<?php
 

$pagsec = "secreta.php";
$usuario = $_POST["usuario"];
$palabra_secreta = $_POST["palabra_secreta"];
$documento = "usuarios.txt";
$lista_usuarios = file($documento);
$success=false;

foreach($lista_usuarios as $usuarioC){
    $info_usuarios = explode(' ',trim($usuarioC));
//Luego de haber obtenido los valores, ya podemos comprobar:
if ($info_usuarios[0] === $usuario && $info_usuarios[1] === $palabra_secreta) {
    $success=true;
    $_SESSION["nombre_completo"] = $info_usuarios[2];
    $_SESSION["realizo_examen"] = $info_usuarios[4];
    break; 
}
}

if($success){
    $_SESSION["usuario"] = $usuario;
    
    //Luego redireccionamos a la página secreta.php
    echo "<script type='text/javascript'>
    document.location.href = 'secreta.php';
    </script>";
    
} else {  ?> <div class="container-fluid" align="center">
    <div class="row">
        <div class="col-md-12">
            <h2 class="alert alert-danger" role="alert">
                ERROR: usuario o contraseña incorrectos, porfavor verifique sus campos
            </h2>
            
            <a href="formulario.php">Regresar</a>
        </div> 
        
        <?php }


?>



