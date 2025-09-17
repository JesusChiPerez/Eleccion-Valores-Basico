<?php
include_once('./conecta.php');
//PARA BORRAR LOS REGISTTROS DE LA ENCUESTA
$truncate = "TRUNCATE  TABLE votos  ";
$db->query($truncate);


$db->debug();
$i=0;
for($i=1;$i<=1150;$i++){
$create = "INSERT INTO votos  SET id='$i'";
$db->query($create);
}
/*********$create = "UPDATE votos SET O1 = 0, O2 = 0, O3 = 0, usado = 0, date = '0000-00-00 00:00:00'";
$db->query($create);*******/

$db->debug();

?>