<?php
session_start();
error_reporting(E_ERROR | E_WARNING | E_PARSE );
ini_set('display_errors', 1);
ini_set("memory_limit","1024M");
set_time_limit(0);
include('./conecta.php');
//$idPartido = $_GET['idPartido'];
//$idCandidato = $_POST['user'];
$sql = "SELECT count(*) as total FROM `votos` WHERE usado='1'";
$resultados = $db->get_row($sql);
//$db->debug();
//echo $sql;
$total=$resultados->total;
//echo "<br>filas = $filas<br>";
/*foreach ( $resultados as $resultado ) 
		{
//$nombre = $resultado->nombre.' '.$resultado->ap_pat.' '.$resultado->ap_mat;



$json=array(
	$resultado->cargo_n, //1
	$resultado->id,
	$resultado->folio,
	$resultado->cargo,
	$resultado->domicilio,
	$resultado->nombre,
	$resultado->ap_pat,
	$resultado->ap_mat,
	$resultado->apodo,
	$resultado->genero,
	$resultado->lug_nac,
	$resultado->fecha_nac,
	$resultado->tiempo_res,
	$resultado->clave_elect, //14
	$resultado->solicitud, //15
	$resultado->acta,
	$resultado->credencial,
	$resultado->constanciaRfe,
	$resultado->constanciaResidencia,
	$resultado->declaracionFiscal,
	$resultado->escritoNofiscal,
	$resultado->declaracionPatrimonial,
	$resultado->declaracionNointereses,
	$resultado->constanciaRegistro,
	$resultado->capacidad,
	$resultado->otro, //26
	"askjakjskjh",
	"1");
//print_r($json);
}

*/

//$json = array_map('utf8_encode', $json);
$json = array();
$json=array(
	$resultados->total);
$resultadosJson = json_encode($json); 
echo $_GET['jsoncallback'] . '(' . $resultadosJson . ');';
//echo json_encode($total); 

?>