<?php
$files = glob('impresiones/*'); //obtenemos todos  los nombres de los ficheros
foreach($files as $file){
    if(is_file($file))
    unlink($file); //elimino el fichero
}
$json = array();
$json['status'] = "ok"; 
$json['total'] = $total;
$resultadosJson = json_encode($json); 
echo $_GET['jsoncallback'] . '(' . $resultadosJson . ');'; 
?>