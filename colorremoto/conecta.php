<?php 
//error_reporting(E_ALL);
	include_once "./include/ez_sql_core.php";
	include_once "./include/ez_sql_pdo.php";
	$db = new ezSQL_pdo('mysql:host=localhost;dbname=ucarolina2023', 'root', 'urnita2018');
	// See what just happened!
/*
	$db->select("sec14");

 

foreach ( $db->get_col("SHOW TABLES",0) as $table_name )

{

 

            $db->debug();

            $db->get_results("DESC $table_name");

 

}

 

$db->debug();*/
/*
$sql = "SELECT activo 
		FROM  control
		WHERE id='1'";

$resultados = $db->get_results($sql);

foreach ( $resultados as $resultado ) 
		{
			if($resultado->activo==0){
									header("location: ticketApertura.php");	
									}
			else{
			echo "error";
			}
		}

$db->debug();*/

?>