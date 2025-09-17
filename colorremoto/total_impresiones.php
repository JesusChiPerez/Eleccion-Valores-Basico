<?php


$urna = $_GET['urna'];


$message = "0";

$myFile = "impresiones/$urna.txt";
//echo $myFile;
$fh = fopen($myFile, 'a');
        $total = file_get_contents($myFile);
        //echo "<br> Total = ".$total;



//echo json_encode($total); 
$json = array();
$json['status'] = "ok"; 
$json['total'] = $total;
$resultadosJson = json_encode($json); 
echo $_GET['jsoncallback'] . '(' . $resultadosJson . ');'; 

?>