<?php
    include "menu.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/index.css">
    <title>Inicio</title>
</head>

<body>
    <section id="Intro">
        <div class=Introduccion>
            <article id="Introduccion">
                <h1>Certificaciones++</h1>
                <?php
                    echo "Fecha de ultima modificacion: ";
                    echo date ("F d Y H:i:s.", getlastmod());
                ?>
                <p>
                    Nuestras certificaciones se mantienen al día, lo que te permite a travéz de un simple examen poder añadir a tu 
                    curriculum distintos lenguajes de progrmación usados actualmente. Nosotros te permitimos avanzar en tus sueños,
                    ya sea para obtener un ascenso o para conseguir ese trabajo que tanto deseas.
                </p>
                <p>
                    Y recureda que estamos Certificando cada vez ++.
                </p>
            </article>
            <aside id="Imagen_Introduccion">
                <div class="Imagen">
                    <img src="Images/logo.png" alt="Nuestro logo" id="Imagen_introduccion" class="Imagen1" width="300px" >
                    <div class="overlay1">Certificando cada vez ++</div>
                </div>
            </aside>
        </div>
    </section>

    <hr>

    <section id=certificaciones>
        <h1>Conoce nuestras certificaciones</h1>
        <a href="Certificacion1.php">
            <img src="Images/Cplusplus.jpg" alt="C + +" id="C_Plus">
        </a>
        <a href="Certificacion2.php">
            <img src="Images/Java.jpeg" alt="Java" id="Java">
        </a>
        <a href="Certificacion3.php">
            <img src="Images/html.jpeg" alt="html" id="html">
        </a>
        <a href="Certificacion4.php">
            <img src="Images/php.png" alt="PHP" id="PHP">
        </a>
    </section>

    <hr>

   <section id="Instructores">
        <h1>¿Cress que vas a reprobar?</h1>
        <h3>Contacta a uno de nuestros instructores certificados</h3>
        <div>
            <table>
                <tr id="fotos">
                    <th><img src="Images/Montse.jpg" alt="Montse" width="200px" height="200px"></th>
                    <th><img src="Images/Donovan.jpg" alt="Donovan" width="200px" height="200px"></th>
                    <th><img src="Images/Luis.jpg" alt="Luis" width="200px" height="200px"></th>
                    <th><img src="Images/Cesar.jpg" alt="Cesar" width="200px" height="200px"></th>
                    <th><img src="Images/Osmar.jpg" alt="Osmar" width="200px" height="200px"></th>
                </tr>
                <tr id="nombre">
                    <td>Montserrat Garcia</td>
                    <td>Donovan Jerez</td>
                    <td>Luis Jimenez</td>
                    <td>Cesar Aleman</td>
                    <td>Osmar Alvarez</td>
                </tr>
                <tr id="Telefono">
                    <td>465 128 1896</td>
                    <td>449 197 4620</td>
                    <td>449 347 2937</td>
                    <td>449 583 7296</td>
                    <td>449 150 1334</td>
                </tr>
                <tr id="lenguajes">
                    <td>C++, html</td>
                    <td>Java, C++, PHP</td>
                    <td>Java, C++, html, PHP</td>
                    <td>Java, C++</td>
                    <td>C++, html</td>
                </tr>
            </table>
        </div>
   </section>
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
