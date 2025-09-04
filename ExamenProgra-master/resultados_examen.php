<?php
  include "menu.php";

echo "<link rel='stylesheet' href='CSS/index.css'>";
echo "<body>";
$fh = fopen("resultados.txt", "r");
echo "<h3>Datos de los aplicantes:</h3>";
while ($line = fgets($fh)) {
  // <... Do your work with the line ...>
   
   echo "<div class='container-fluid' align='center'>
   <div class='row'>
       <div class='col-md-12'>
           
           <p>
           $line           
           </p>
       </div>
   </div>
</div>";
   
}
fclose($fh);
echo "</body>";
?>