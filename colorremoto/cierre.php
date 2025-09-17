<?php
session_start();
$codigo=$_GET['codigo'];
include_once('./conecta.php');
$codigos = 100;
$opciones  =7;

$sql = $db->get_row("SELECT activo FROM CONTROL WHERE id='1'");
//$db->debug();

$dbname  = "ucarolina2023";
$dsn = "myqsql";
$user = "root";
$password = "urnita2018";
try {
    $dsn = "mysql:host=localhost;dbname=$dbname";
    $dbh = new PDO($dsn, $user, $password);
} catch (PDOException $e){
    echo $e->getMessage();
}

$update = "UPDATE  control  SET activo='0' WHERE id='1'";
$stmt = $dbh->prepare($update);
$stmt->execute();


$activo = "UPDATE  control  SET activo='0' WHERE id='1'";

//echo $activo;

$db->query($activo);


for($i=1;$i<=$codigos;$i++){
//$votosCodigos = "UPDATE  codigos  SET voto='0' WHERE id='$i'";
//$db->query($votosCodigos);
}

for($i = 1;$i <= $opciones; $i++)
{
  switch ($i) {
  case 1:
  $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
  //$db->query($sql);
  //$db->debug();
  $op1 = $sql->result;
  break;
  case 2:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   //$db->debug();
   $op2 = $sql->result;
  break;
  case 3:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   //$db->debug();
   $op3 = $sql->result;
  break;
  case 4:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   //$db->debug();
   $op4 = $sql->result;
  break;
  case 5:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   //$db->debug();
   $op5 = $sql->result;
  break;
  case 6:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   //$db->debug();
   $op6 = $sql->result;
  break;
  case 7:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   //$db->debug();
   $op7 = $sql->result;
  break;
  case 8:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   //$db->debug();
   $op8 = $sql->result;
  break;
  case 9:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   //$db->debug();
   $op9 = $sql->result;
  break;
  case 10:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   //$db->debug();
   $op10 = $sql->result;
  break;
  case 11:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   //$db->debug();
   $op11 = $sql->result;
  break;
  case 12:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op12 = $sql->result;
  break;
  case 13:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op13 = $sql->result;
  break;
  case 14:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op14 = $sql->result;
  break;
  case 15:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op15 = $sql->result;
  break;
  case 16:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op16 = $sql->result;
  break;
  case 17:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op17 = $sql->result;
  break;
  case 18:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op18 = $sql->result;
  break;
  case 19:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op19 = $sql->result;
  break;
  case 20:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op20 = $sql->result;
  break;
  case 21:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op21 = $sql->result;
  break;
  case 22:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op22 = $sql->result;
  break;
  case 23:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op23 = $sql->result;
  break;
  case 24:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op24 = $sql->result;
  break;
  case 25:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op25 = $sql->result;
  break;
  case 26:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op26 = $sql->result;
  break;
  case 27:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op27 = $sql->result;
  break;
  case 28:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op28 = $sql->result;
  break;
  case 29:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op29 = $sql->result;
  break;
  case 30:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op30 = $sql->result;
  break;
  case 31:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op31 = $sql->result;
  break;
  case 32:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op32 = $sql->result;
  break;
  case 33:
   $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
   $op33 = $sql->result;
  break;
}
  $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE usado='1'");
  $totalcodigos = $sql->result;
  //$lineas[] = new Linea($texto, $votosop);
}

//$_SESSION['codigo'] = '0001'; 
$json = array();
$json['status']="ok"; 
//$json['codigo'] = $codigo;
$json['activo'] = '1';
$json['op1'] = $op1;
$json['op2'] = $op2;
$json['op3'] = $op3;
$json['op4'] = $op4;
$json['op5'] = $op5;
$json['op6'] = $op6;
$json['op7'] = $op7;
$json['op8'] = $op8;
$json['op9'] = $op9;
$json['op10'] = $op10;
$json['op11'] = $op11;
$json['op12'] = $op12;
$json['op13'] = $op13;
$json['op14'] = $op14;
$json['op15'] = $op15;
$json['op16'] = $op16;
$json['op17'] = $op17;
$json['op18'] = $op18;
$json['op19'] = $op19;
$json['op20'] = $op20;
$json['op21'] = $op21;
$json['op22'] = $op22;
$json['op23'] = $op23;
$json['op24'] = $op24;
$json['op25'] = $op25;
$json['op26'] = $op26;
$json['op27'] = $op27;
$json['op28'] = $op28;
$json['op29'] = $op29;
$json['op30'] = $op30;
$json['op31'] = $op31;
$json['op32'] = $op32;
$json['op33'] = $op33;
$json['total'] = $totalcodigos;
$resultadosJson = json_encode($json); 
echo $_GET['jsoncallback'] . '(' . $resultadosJson . ');'; 

?> 