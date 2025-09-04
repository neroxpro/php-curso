<?php
if( !headers_sent() && '' == session_id() ) {
  session_start();
}
if (empty($_SESSION["usuario"])) {

?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
      integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
      crossorigin="anonymous"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Raleway:wght@300&display=swap"
      rel="stylesheet"
    />
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
  </head>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="Images/Favicon.png">
</head>

<body>
  <body>
    <div id="Menu">
      <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="index.php">Certification++</a>
        <button
          class="navbar-toggler"
          type="button"
          data-toggle="collapse"
          data-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-expanded="false">
                    Certificaciones
                  </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="Certificacion1.php">Certificación C++</a>
                            <a class="dropdown-item" href="Certificacion2.php">Certificación JAVA</a>
                            <a class="dropdown-item" href="Certificacion3.php">Certificación HTML</a>
                            <a class="dropdown-item" href="Certificacion4.php">Certificación PHP</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Acerca.php">Acerca de nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Contacto.php">Contactanos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="simPago.php">Pagar Certificación</a>
                    </li>
                </ul>
                <form class="form-inline my-2 my-lg-0">
                    <button class="btn btn-outline-success my-2 my-sm-0" type="button" onclick="login();">Log in</button>
                </form>
            </div>
        </nav>
    </div>
    <script>
        function login() {
          document.location.href = "formulario.php"; //llama al formulario de log in
        }
    
    </script>  
</body>

</html>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mr-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.php"
                >Inicio</span></a
              >
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                  Certificaciones
                </a>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="Certificacion1.php">Certificación C++</a>
                  <a class="dropdown-item" href="Certificacion2.php">Certificación JAVA</a>
                  <a class="dropdown-item" href="Certificacion3.php">Certificación HTML</a>
                  <a class="dropdown-item" href="Certificacion4.php">Certificación PHP</a>
                </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Acerca.php">Acerca de nosotros</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Contacto.php">Contactanos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="simPago.php">Pagar Certificación</a>
            </li>
          </ul>
          <form class="form-inline my-2 my-lg-0">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">
              Log in
            </button>
          </form>
        </div>
      </nav>
    </div>
  </body>
</html>

<?php } else{
?>

<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
      integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
      crossorigin="anonymous"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Raleway:wght@300&display=swap"
      rel="stylesheet"
    />
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
  </head>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="Images/Favicon.png">
</head>

<body>
  <body>
    <div id="Menu">
      <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="index.php">Certification++</a>
        <button
          class="navbar-toggler"
          type="button"
          data-toggle="collapse"
          data-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" role="button" data-toggle="dropdown" aria-expanded="false">
                    Certificaciones
                  </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="Certificacion1.php">Certificación C++</a>
                            <a class="dropdown-item" href="Certificacion2.php">Certificación JAVA</a>
                            <a class="dropdown-item" href="Certificacion3.php">Certificación HTML</a>
                            <a class="dropdown-item" href="Certificacion4.php">Certificación PHP</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Acerca.php">Acerca de nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Contacto.php">Contactanos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="simPago.php">Pagar Certificación</a>
                    </li>
                    <?php if($_SESSION["usuario"] === "admin"){?>
                    <li class="nav-item">
                        <a class="nav-link" href="resultados_examen.php">Datos Examen</a>
                    </li>
                    <?php } ?>
                </ul>
                <span class="navbar-text">
                    <?php
                      echo $_SESSION["usuario"];
                    ?>
                  </span>
                <form class="form-inline my-2 my-lg-0">
                    <button class="btn btn-outline-success my-2 my-sm-0" type="button" onclick="login();">Cerrar Sesión</button>
                </form>
            </div>
        </nav>
    </div>
    <script>
        function login() {
          document.location.href = "logout.php"; //llama al formulario de log in
        }
    
    </script>  
</body>

</html>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mr-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.php"
                >Inicio</span></a
              >
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                  Certificaciones
                </a>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="Certificacion1.php">Certificación C++</a>
                  <a class="dropdown-item" href="Certificacion2.php">Certificación JAVA</a>
                  <a class="dropdown-item" href="Certificacion3.php">Certificación HTML</a>
                  <a class="dropdown-item" href="Certificacion4.php">Certificación PHP</a>
                </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Acerca.php">Acerca de nosotros</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Contacto.php">Contactanos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="simPago.php">Pagar Certificación</a>
            </li>
            <?php if($_SESSION["usuario"] === "admin"){?>
                    <li class="nav-item">
                        <a class="nav-link" href="datosexamen.php">Datos Examen</a>
                    </li>
                    <?php } ?>
                </ul>
                <span class="navbar-text">
                    <?php
                      echo $_SESSION["usuario"];
                    ?>
                  </span>
                <form class="form-inline my-2 my-lg-0">
                    <button class="btn btn-outline-success my-2 my-sm-0" type="button" onclick="login();">Cerrar Sesión</button>
                </form>
            </div>
        </nav>
    </div>
    <script>
        function login() {
          document.location.href = "logout.php"; //llama al formulario de log in
        }
    
    </script> 
  </body>
</html>
<?php
}
?>