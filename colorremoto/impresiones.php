<?php
//$vars = get_defined_vars();  
 // print_r($vars);  

$urna = $_GET['urna'];

//echo  $urna."|||||<br>";

$urna = trim($urna);

//echo  $urna."|||||<br>";

$message = "0";

$myFile = "impresiones/$urna.txt";

//echo  $myFile;

/*
if (file_exists($ruta)) {
  $fh = fopen($ruta, 'a');
  fwrite($fh, $message."\n");
} else {
  $fh = fopen($ruta);s
  fwrite($fh, $seleccion."\n");
}
fclose($fh);

*/
/*
$fh = fopen($file, (file_exists($file)) ? 'a' : 'w');
fwrite($fh, $message."\n");
fclose($fh);
*/
/*
if (file_exists($myFile)) {
  echo "Si existe";
  $fh = fopen($myFile, 'a');
} else {
  echo "No existe";
  file_put_contents($myFile, $newFileContent);
  $fh = fopen($myFile, 'w');
} 
fwrite($fh, $message."\n");
fclose($fh);
*/




if (file_exists($myFile))
 {    
        //echo 'file found!';
        $fh = fopen($myFile, 'a');
        $total = file_get_contents($myFile);
        //echo "<br> Total = ".$total;
        //fwrite($fh,"");
        fclose($fh);
        
        $fh = fopen($myFile, (file_exists($myFile)) ? 'w+' : 'w+');
        $total++;
        fwrite($fh, $total);
        fclose($fh);
$json = array();
$json['status']="ok"; 
$resultadosJson = json_encode($json); 
echo $_GET['jsoncallback'] . '(' . $resultadosJson . ');'; 
 } 
else
 {     
  echo "<br>";
        //echo '
        //does not exist';
        $fh = fopen($myFile, (file_exists($myFile)) ? 'a' : 'w');
        fwrite($fh, '0');
        fclose($fh);
$json = array();
$json['status']="ok"; 
$resultadosJson = json_encode($json); 
echo $_GET['jsoncallback'] . '(' . $resultadosJson . ');'; 

  } 
/*
$file = fopen($file, "w") or die ("No puedo crear el archivo");

fwrite($file, $seleccion);

//fwrite($file, "Otra más" . PHP_EOL);

fclose($file);*/

//The name of the file that we want to create if it doesn't exist.
//$file = 'test.txt';

//Use the function is_file to check if the file already exists or not.


?>