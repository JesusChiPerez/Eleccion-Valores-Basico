<?php //Ejemplo aprenderaprogramar.com

$file = fopen("reimprime.txt", "r");

while(!feof($file)) {

//echo fgets($file). "<br />";
$seleccion = fgets($file). "<br />";
echo $seleccion;

}

fclose($file);

?>