<?php 
    
    include "menu.php";

    //echo print_r($_POST);
    
    
    $tiempo_en_contestar = $_POST["hms"];
    $contador_respuestas_correctas = 0;
    
    foreach ($_POST as $key => $value)
    {
        switch ($key) {
            case "respuesta1":{ 
                if($_POST[$key] == "opcion1")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta2":{ 
                if($_POST[$key] == "opcion1")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta3":{ 
                if($_POST[$key] == "opcion1")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta4":{ 
                if($_POST[$key] == "opcion1")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta5":{ 
                if($_POST[$key] == "opcion2")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta6":{ 
                if($_POST[$key] == "opcion3")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta7":{ 
                if($_POST[$key] == "opcion3")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta8":{ 
                if($_POST[$key] == "opcion3")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
                
            case "respuesta9":{ 
                if($_POST[$key] == "opcion1")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta10":{ 
                if($_POST[$key] == "opcion3")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta11":{ 
                if($_POST[$key] == "opcion1")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta12":{ 
                if($_POST[$key] == "opcion1")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
                
            case "respuesta13":{ 
                if($_POST[$key] == "opcion1")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
                
            case "respuesta14":{ 
                if($_POST[$key] == "opcion3")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta15":{ 
                if($_POST[$key] == "opcion1")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            case "respuesta16":{ 
                if($_POST[$key] == "opcion2")
                {
                    $contador_respuestas_correctas++;
                }           
            }
                break;
            default:
                break;
        }
    }
    
    //para la calificacion
    $calificacion = $contador_respuestas_correctas * 10 /8;    
    $aprobado = "";
    if($calificacion > 7)
    {
        $aprobado = "APROBADO";
    }
    else
    {
        $aprobado = "NO APROBADO";
    }
    
    
    //Guardar informacion en el archivo txt
    $archivo = fopen('./TXT/resultados.txt','a'); 
    date_default_timezone_set('America/Mexico_City');
    $fecha=date('d/m/y H:m:s');
    $linea = "USUARIO: ".$_SESSION['usuario'].' | CERTIFICACION: certificacion c++ | CALIFICACION: '.$calificacion.' | '. $aprobado. ' | FECHA: '. $fecha . ' | TIEMPO EN REALIZAR EXAMEN: '. $tiempo_en_contestar ."\r\n";
   // $linea = 'USUARIO: [poner usuario de sesion] | CERTIFICACION: certificacion c++ | CALIFICACION: '.$calificacion.' | '. $aprobado. ' | FECHA: '. $fecha . ' | TIEMPO EN REALIZAR EXAMEN: '. $tiempo_en_contestar ."\r\n";
    fputs($archivo,$linea); 
    
    fclose($archivo);
    
?>



<div class="card">
  <div class="card-header">
    Resultado
  </div>
  <div class="card-body">
    <?php  
    if($calificacion > 7)
    {
        echo '<div class="alert alert-success" role="alert">
                Usted Aprobo el examen!!!
              </div>';
    }
    else
    {
        echo '<div class="alert alert-danger" role="alert">
                Reprobado por burro!!!
              </div>';
    }
    
    echo '<h5 class="card-title">Sus resultados</h5>';
    echo '<p class="card-text">Calificacion: '.$calificacion.'</p>';
    echo '<p class="card-text">Tiempo en Responder: '.$tiempo_en_contestar.'</p>';
    
    if($calificacion > 7)
    {
        echo '<a href="Certificado.php?tiempo='.$tiempo_en_contestar.'" class="btn btn-primary" target="_blank">Imprimir Certificado</a>';
    }
    else
    {
        echo '<a href="index.php" class="btn btn-primary">Finalizar</a>';
    }
    ?>
  </div>
</div>
