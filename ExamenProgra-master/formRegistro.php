<?php
    include "menu.php";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="CSS/index.css">
    <title>Registro</title>
</head>

<body>
   


<div class="divilog" align="center">

    <form action="registro.php" method="post">
            <h2>Registro</h2>
        <input class="caja" name="nombres" type="text" placeholder="Nombre(s) y apellidos" required size="60">
        <br><br>
        <input class="caja" name="correo" type="text" placeholder="Email" required size="60">
        <br><br>
        <input class="caja" name="usuario" type="text" placeholder="Nombre de usuario" required size="60">
        <br><br>
        <input class="caja" aria-atomic=""name="palabra_secreta" type="password" placeholder="Contraseña" required size="60">
        <br><br>
        <input class="btn-borde" type="submit" value="Crear Cuenta">
        
        
    </form>

</div>
<footer>
    <div id="footer" class="container-fluid">
      <div class="row">
        <div class="col-.5">
          <img src="Images/Favicon.png" alt="logo" />
        </div>
        <div class="col-1">
          <p>Certification++</p>
        </div>
        <div id="centro" class="col">
          <a href="#">Política de Privacidad</a>
          <a id="separador" href="#">|</a>
          <a href="#">Información legal</a>
        </div>
        <div class="col-1.5">
          <p>Copyright &#169 2022 Certification++</p>
        </div>
      </div>
    </div>
  </footer>

</body>

</html>
