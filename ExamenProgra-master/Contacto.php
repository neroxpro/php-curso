<?php
    include "menu.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactanos</title>
    <link rel="stylesheet" href="CSS/contacto.css">
    <link rel="stylesheet" href="CSS/index.css">
</head>
<body>
    <section id="Contacto">
        <h1>Contactanos</h1>
        <div class="contenedor">
            <div id="Formulario">
            <?php
                require 'PHP/Exception.php';
                require 'PHP/PHPMailer.php';
                require 'PHP/SMTP.php';
                use PHPMailer\PHPMailer\PHPMailer;
                use PHPMailer\PHPMailer\Exception;

                if($_SERVER["REQUEST_METHOD"] == "POST"){
                    $email = $_POST["mail"];

                    $mail = new PHPMailer(true);

                    try{
                        //Server settings
                        $mail->isSMTP();
                        $mail->Host       = 'smtp.office365.com';                   
                        $mail->SMTPAuth   = true;                                   
                        $mail->Username   = 'al292422@edu.uaa.mx';                  
                        $mail->Password   = 'uaa.Lu1s';                               
                        $mail->SMTPSecure = 'tls';
                        $mail->Port       = 587;
                        
                        $mail->setFrom('al292422@edu.uaa.mx', 'Certificaciones++');
                        $mail->addAddress($email);
                        
                        $mail->isHTML(true);
                        $mail->Subject = 'Resumen';
                        $mail->Body    = '<h1>Tus preguntas seran respondidas en breve</h1>';
                        #This is the body in plain text for non-HTML mail clients
                        $mail->AltBody = 'Te responderé en breve';

                        $mail->send();


                    }
                    catch(Exception $e){
                        echo "No se pudo enviar el mensaje. Mailer Error: {$mail->ERRORINFO}";
                    }
                }else{
            ?>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <label for="nombre">Nombre</label><br>
                    <input type="text" name="nombre" id="nombre" placeholder="  Nombres                     Apellidos" size="50"><br><br>
                    <label for="mail">E-mail</label> <br>
                    <input type="email" name="mail" id="mail" placeholder="direccion@dominio.com" size="45"> <br>
                    <br>
                    <label for="mensaje">Dejanos tus preguntas </label> <br>
                    <textarea name="mensaje" id="mensaje" cols="70" rows="10"></textarea> <br>

                    <button type="submit" class="btn btn-outline-success">Enviar</button>
                </form>
            <?php
                }
            ?>
            </div>

            <div id="Direccion">
                <h2>Información de contacto</h2>
                <p>
                    Av. Universidad 940, Ciudad Universitaria <br>
                    CP 20100 <br>
                    Aguascalientes, Ags., Mexico <br>
                    Telefono: (449) 910 7400 <br>
                </p>
            </div>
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