<?php
session_start();
error_reporting(E_ERROR | E_WARNING | E_PARSE );
ini_set('display_errors', 1);
ini_set("memory_limit","1024M");
set_time_limit(0);
include('conecta.php');
//$idPartido = $_GET['idPartido'];
//$idCandidato = $_POST['user'];
$sql = "SELECT activo 
		FROM  control
		WHERE id='1'";
$resultados = $db->get_results($sql);
//$db->debug();
//echo $sql;
$filas=$db->num_rows;
//echo "<br>filas = $filas<br>";
foreach ( $resultados as $resultado ) 
		{
//$nombre = $resultado->nombre.' '.$resultado->ap_pat.' '.$resultado->ap_mat;


$json = array();
$json=array(
	$resultado->activo,
	);
//print_r($json);
}


//$$json = array();
//$json['status']="ok"; 
$resultadosJson = json_encode($json); 
echo $_GET['jsoncallback'] . '(' . $resultadosJson . ');';
?>