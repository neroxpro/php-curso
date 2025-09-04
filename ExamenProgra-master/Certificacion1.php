<?php
    include "menu.php";
    error_reporting(0);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificación C++</title>
    <link rel="stylesheet" href="CSS/index.css">
</head>
<body>
    <div class="container">
        <div id="rowcertificacion" class="row">
            <div class="col">
                <h1 class="card-title">Certificación en C++</h1>
                <p class="card-text">Certificación para lenguaje de programación C++</p>
                <?php if($_SESSION["realizo_examen"]== false){ ?>
                <a type="button" href="Examen.php" class="btn btn-primary">Certificarse</a>
                <?php } else{?>
                    
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                        Certificarse
                    </button>

                    
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Advertencia</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                Solo un intento por usuario.
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                               
                            </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                    
            </div>
        </div>
        <div id="rowcertificacion" class="row jutify-content-center">
            <div class="col">
                <div class="card" style="width: 20rem;">
                    <img src="Images/cardCPP.jpg" class="card-img-top" alt="Certificación en C++">
                    <div class="card-body">
                        <h5 class="card-title">Detalles:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Examen de certificación del lenguaje de programación C++</li>
                        <li class="list-group-item">Examen de 30 minutos</li>
                        <li class="list-group-item">8 preguntas aleatorias</li>
                        <li class="list-group-item">Calificación mínima de 7 para aprovar</li>
                        <li class="list-group-item">Costo de $200</li>
                    </ul>
                </div>
            </div>
            <div class="col">
                <div class="card" style="width: 20rem;">
                    <img src="Images/temario.jpg" class="card-img-top" alt="Temario">
                    <div class="card-body">
                        <h5 class="card-title">Temario:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Tipos de datos</li>
                        <li class="list-group-item">Operadores y expresiones</li>
                        <li class="list-group-item">Estructuras de control</li>
                        <li class="list-group-item">Constantes y variables</li>
                        <li class="list-group-item">Conversiones de variables</li>
                        <li class="list-group-item">Declaración de funciones</li>
                        <li class="list-group-item">Definición de funciones</li>
                        <li class="list-group-item">Paso de parámetros</li>
                        <li class="list-group-item">Retorno de valores</li>
                        <li class="list-group-item">Sobrecarga de funciones</li>
                        <li class="list-group-item">Recusrividad</li>
                        <li class="list-group-item">Punteros</li>
                        <li class="list-group-item">Funciones inline</li>
                        <li class="list-group-item">Clases</li>
                        <li class="list-group-item">Métodos</li>
                        <li class="list-group-item">Constructores y deconstructores</li>
                        <li class="list-group-item">Herencia y polimorfismo</li>
                        <li class="list-group-item">Sobrecarga de operadores</li>
                        <li class="list-group-item">Librerías de clases</li>
                    </ul>
                </div>
            </div>
            <div class="col">
                <div class="card" style="width: 20rem;">
                    <img src="Images/logo.png" class="card-img-top" alt="Logo">
                    <div class="card-body">
                        <h5 class="card-title">¿Qué obtendré?</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Un certificado no oficial con su nombre y fecha de emisión, que avale sus conocimientos sobre C++. Este documento no es válido para ninguna empresa, no nos hacemos responsables de su uso indebido.</li>
                    </ul>
                </div>
            </div>
        </div>
        <div id="rowcertificacion" class="row">
            <div class="col">
                <h2>Algunos cursos que te pueden servir</h2>
            </div>
            <div class="w-100"></div>
            <div class="col">
                <div class="card-group">
                    <div id="cursos" class="card">
                        <a href="https://www.udemy.com/course/curso-de-cpp-basico-a-avanzado/" target="_blank">
                            <img src="Images/udemy.png" alt="Curso Udemy">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">Udemy</h5>
                        </div>
                    </div>
                    <div id="cursos" class="card">
                        <a href="https://www.edx.org/es/aprende/lenguaje-c-plus" target="_blank">
                            <img src="Images/edx.png" alt="Curso EDX">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">EDX</h5>
                        </div>
                    </div>
                    <div id="cursos" class="card">
                        <a href="https://codigofacilito.com/cursos/c-plus-plus" target="_blank">
                            <img src="Images/codigofacilito.png" alt="Curso Codigofacilito">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">Codigofacilito</h5>
                        </div>
                    </div>
                    <div id="cursos" class="card">
                        <a href="https://platzi.com/cursos/c-plus-plus/" target="_blank">
                            <img src="Images/platzi.png" alt="Curso Platzi">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">Platzi</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="rowcertificacion" class="row">
            <div class="col">
                <h2>Algunas empresas que usan C++</h2>
            </div>
            <div class="w-100"></div>
            <div class="col">
                <div id="empresas" class="card-deck">
                    <div class="card">
                        <a href="https://www.bbva.mx/" target="_blank">
                            <img class="card-img-top" src="Images/bbva.jpg" alt="BBVA">
                        </a>
                    </div>
                    <div class="card">
                        <a href="https://www.coppel.com/" target="_blank">
                            <img class="card-img-top" src="Images/coppel.jpg" alt="Coppel">
                        </a>
                    </div>
                    <div class="card">
                        <a href="https://hotel-shops.com/" target="_blank">
                            <img class="card-img-top" src="Images/hotelshops.jpg" alt="HotelShops">
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div id="rowcertificacion" class="row">
            <div class="col">
                <h2>Otras certificaciones</h2>
            </div>
            <div class="w-100"></div>
            <div class="col">
                <div id="carrusel" class="carousel slide" data-ride="carousel">
                    <ul class="carousel-indicators">
                        <li data-target="#demo" data-slide-to="0" class="active"></li>
                        <li data-target="#demo" data-slide-to="1"></li>
                        <li data-target="#demo" data-slide-to="2"></li>
                    </ul>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <a href="Certificacion2.php">
                                <img src="Images/cardJAVA.jpg" alt="JAVA">
                                <div class="carousel-caption">
                                    <h3>Certificación de JAVA</h3>
                                </div>
                            </a>
                        </div>
                        <div class="carousel-item">
                            <a href="Certificacion3.php">
                                <img src="Images/cardHTML.jpg" alt="HTML">
                                <div class="carousel-caption">
                                    <h3>Certificación de HTML</h3>
                                </div>
                            </a>
                        </div>
                        <div class="carousel-item">
                            <a href="Certificacion4.php">
                                <img src="Images/cardPHP.jpg" alt="PHP">
                                <div class="carousel-caption">
                                    <h3>Certificación de PHP</h3>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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