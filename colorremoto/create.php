<?php
include_once('./conecta.php');
//PARA BORRAR LOS REGISTTROS DE LA ENCUESTA
//$truncate = "TRUNCATE  TABLE votos  ";
//$db->query($truncate);
//$db->debug();


//$i=0;
//for($i=1;$i<=1150;$i++){
//$create = "INSERT INTO votos  SET id='$i'";
//$db->query($create);
//$db->debug();
//}


//PARA BORRAR LOS REGISTTROS DE LA ENCUESTA
$truncate = "TRUNCATE  TABLE codigos  ";
//$db->query($truncate);
$db->debug();


$i=0;
for($i=1;$i<=2090;$i++){

	if($i<10){
		$CONCAT='000';
	}
	else if($i>9||$i<=100)
	{
		$CONCAT='00';
	}
$create = "INSERT INTO codigos  SET id='$i',codigo=LPAD('IEC-',";
//$db->query($create);
$db->debug();
}
?>