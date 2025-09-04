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
        <title>Examen</title>
    </head>
    <body>
        <?php
            
            $_SESSION["realizo_examen"] = false;
            if(empty($_SESSION["usuario"])){
                echo "<script type='text/javascript'>
                document.location.href = 'formulario.php';
                </script>";
            }elseif($_SESSION["pago"]=="true"){
                $_SESSION["realizo_examen"] = true;
        ?>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1>Bienvenido al examen</h1>
                </div>
                <div>
                </div>
            </div>

            <div class="row">
                <form action="valida_respuestas.php" method="post">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                Tiempo Transcurrido del Examen:
                                <input type="text" readonly class="form-control-plaintext" id="hms" name="hms" value="00:00:00">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">Contesta las preguntas correctamente</h5>


                                <?php
                                $fp = fopen("preguntas.txt", "r");
                                $matriz_preguntas = [];
                                $matriz_respuestas = [];
                                $contador = 0;
                                $contador_pregunta = 1;
                                $linea1 = "";
                                $linea2 = "";
                                $linea3 = "";
                                $linea4 = "";

                                while (!feof($fp)) {
                                    $linea = fgets($fp);

                                    if ($contador < 4) {
                                        if ($contador == 0) {
                                            $linea1 = $linea;
                                        }

                                        if ($contador == 1) {
                                            $linea2 = $linea;
                                        }
                                        if ($contador == 2) {
                                            $linea3 = $linea;
                                        }
                                        if ($contador == 3) {
                                            $linea4 = $linea;
                                        }

                                        $contador++;
                                    } else {
                                        /* Pregunta */
                                        $matriz_preguntas[$contador_pregunta] = $linea1;

                                        /* Respuesta */
                                        $matriz_respuestas[$contador_pregunta][0] = '<div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="respuesta' . $contador_pregunta . '"  
                                                id="respuesta' . $contador_pregunta . '" value="opcion1">
                                            <label class="form-check-label" for="respuesta' . $contador_pregunta . '">' . $linea2 . '</label>
                                          </div>';

                                        $matriz_respuestas[$contador_pregunta][1] = '<div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="respuesta' . $contador_pregunta . '" 
                                                id="respuesta' . $contador_pregunta . '" value="opcion2">
                                            <label class="form-check-label" for="respuesta' . $contador_pregunta . '">' . $linea3 . '</label>
                                          </div>';

                                        $matriz_respuestas[$contador_pregunta][2] = '<div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="respuesta' . $contador_pregunta . '" 
                                                id="respuesta' . $contador_pregunta . '" value="opcion3">
                                            <label class="form-check-label" for="respuesta' . $contador_pregunta . '">' . $linea4 . '</label>
                                          </div>';

                                        $contador = 0;
                                        $contador_pregunta++;
                                    }
                                }
                                fclose($fp);

                                $contador_pregunta_examen = 1; //cantidad de preguntas a mostrar en el examen
                                $arreglo_imprimir_preguntas = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16);
                                $arreglo_imprimir_respuestas = array(0, 1, 2);

                                shuffle($arreglo_imprimir_preguntas);

                                foreach ($arreglo_imprimir_preguntas as $num_pregunta) {

                                    echo '<div class="form-group"><label for="exampleFormControlInput' . $contador_pregunta_examen . '">' . $contador_pregunta_examen . ' ' . $matriz_preguntas[$num_pregunta] . '</label><br>';
                                    shuffle($arreglo_imprimir_respuestas);
                                    foreach ($arreglo_imprimir_respuestas as $num_respuesta) {
                                        echo $matriz_respuestas[$num_pregunta][$num_respuesta];
                                    }
                                    echo '</div>';

                                    $contador_pregunta_examen++;
                                    if ($contador_pregunta_examen > 8) {
                                        break;
                                    }
                                }
                                ?>
                                <button type="submit" class="btn btn-primary">Finalizar</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <script>
            init();
            function init() {
                h = 0;
                m = 0;
                s = 0;
                document.getElementById("hms").value = "00:00:00";
                cronometrar();
            }
            function cronometrar() {
                escribir();
                id = setInterval(escribir, 1000);
            }
            function escribir() {
                var hAux, mAux, sAux;
                s++;
                if (s > 59) {
                    m++;
                    s = 0;
                }
                if (m > 59) {
                    h++;
                    m = 0;
                }
                if (h > 24) {
                    h = 0;
                }

                if (s < 10) {
                    sAux = "0" + s;
                } else {
                    sAux = s;
                }
                if (m < 10) {
                    mAux = "0" + m;
                } else {
                    mAux = m;
                }
                if (h < 10) {
                    hAux = "0" + h;
                } else {
                    hAux = h;
                }

                document.getElementById("hms").value = hAux + ":" + mAux + ":" + sAux;
            }
        </script>
        <?php
            }else{
                    echo "<script type='text/javascript'>
                    document.location.href = 'simPago.php';
                    </script>"; 
                }    
        
        ?>
    </body>
</html>