<?php
// Para checar en pantalla los errores que puedan surgir, en producción se pueden comentar estas líneas.
error_reporting(E_ALL);
ini_set('display_errors', '0');

// Ruta del Autoload.php
require __DIR__ . '/autoload.php'; 
//require('autoload.php');
use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

/*
  Este ejemplo imprime un
  ticket de resultado de votaciones desde una impresora térmica ESCPOS
*/


/*
  Una pequeña clase para trabajar mejor con las líneas de votaciones
  Nota: esta clase no es requerida, puedes imprimir usando puro texto de la forma
  que tú quieras
*/
class Linea{

  public function __construct($opcion, $votos){
    $this->opcion = $opcion;
    $this->votos = $votos;
  }
}

/*
Llenado del arreglo de las lineas de Votaciones, no es restrictivo que sea por medio de un arreglo.
*/
include_once('./conecta.php');
/*
$codigos = 48;
$truncate = "TRUNCATE  TABLE votos  ";
$db->query($truncate);
//$db->debug();
for($i=1;$i<=$codigos;$i++){
$create = "INSERT INTO votos  SET id='$i'";
$db->query($create);
//$db->debug();
}
for($i=1;$i<=$codigos;$i++){
$votosCodigos = "UPDATE  codigos  SET voto='0' WHERE id='$i'";
$db->query($votosCodigos);
}

$activo = "UPDATE  control  SET activo='1' WHERE id='1'";
$db->query($activo);
//$db->debug();

$opciones  = 11;
*/
$lineas = array();

for($i = 1;$i <= $opciones; $i++)
{
  switch ($i) {
  case 1:
  $texto = "Joseline Castillo Medellín";
  break;
  case 2:
  $texto = "Abdi Amisadai Velázquez";
  break;
  case 3:
  $texto = "Alondra Guadalupe Rodríguez Muñoz";
  break;
  case 4:
  $texto = "Paola Berenice Cabrera Morales";
  break;
  case 5:
  $texto = "Galilea Sinahí Ruíz de la Cruz";
  break;
  case 6:
  $texto = "Cristal Abigail Vargas Fuentes";
  break;
  case 7:
  $texto = "Angela Rojas Juárez";
  break;
  case 8:
  $texto = "Lesly Azeneth López Díaz";
  break;
  case 9:
  $texto = "Ximena Díaz Medoza";
  break;
  case 10:
  $texto = "Cindy Monserrath Escudero Tovar";
  break;
  case 11:
  $texto = "Itzel Alejandra Zúñiga Llanas";
  break;
}
  $sql = $db->get_row("SELECT COUNT(*) AS result FROM `votos` WHERE O"."$i=1");
  $lineas[] = new Linea($texto, $sql->result);
}

/*
Poner el nombre de la Impresora, recuerda que debes compartirla
  desde el panel de control
*/

$nombre_impresora = "Star TSP100 2"; 


$connector = new WindowsPrintConnector($nombre_impresora);
//$connector=null;
$printer = new Printer($connector);


/*
  nota: Es recomendable que la imagen no sea
  transparente (aunque sea png hay que quitar el canal alfa)
  y que tenga una resolución baja. En mi caso
  la imagen que uso es logoiec_pm1.jpg de 400 x 152 pixeles.
*/

# Vamos a alinear al centro lo próximo que imprimamos
$printer->setJustification(Printer::JUSTIFY_CENTER);

/*
    Cargar e imprimir el logo
*/

try{
  $logo = EscposImage::load("resources/cabildo2018.jpg", true);
    $printer->bitImage($logo);
}catch(Exception $e){ /*No hacemos nada si hay error*/}

/*
   imprime un encabezado
*/
$printer->setJustification(Printer::JUSTIFY_CENTER);
//$printer->text("INSTITUTO ELECTORAL DE COAHUILA" . "\n");
$printer -> text("\n");
$printer -> text("\n");
$printer->setReverseColors(true);
$printer -> setTextSize(2, 3);
$text="APERTURA";
$printer->text($text. "\n");
$text="CASTAÑOS";
$printer->setReverseColors(false);
$printer->text($text, "\n");
$printer -> setTextSize(1, 1);
$printer->setReverseColors(false);
$printer -> selectPrintMode();
#La fecha también
$printer -> text("\n");
$printer -> text(fecha() . "\n");
$printer -> text("\n");
//$printer->text(date("Y-m-d H:i:s") . "\n");


/*
  Imprime las líneas de votaciones
*/

$printer->setJustification(Printer::JUSTIFY_LEFT);
 $rightCols = 5;
 $leftCols = 35;
$total = 0;
foreach ($lineas as $linea) {
  $total += $linea->votos;

//$nombre = strlen($linea->opcion);

        $left = str_pad($linea->opcion, $leftCols,'_') ;
        $right = str_pad($linea->votos, $rightCols, '_', STR_PAD_LEFT);
    $printer->text($left.$right."\n");
}

/* 
Imprime el total
*/
 $rightCols = 5;
 $leftCols =15;
$printer -> selectPrintMode(Printer::MODE_DOUBLE_WIDTH);
    $left = str_pad("TOTAL: ", $leftCols,'_') ;
    $right = str_pad($total, $rightCols, '_', STR_PAD_LEFT);
    $printer->text($left.$right."\n");
$printer -> selectPrintMode();
//$tboletas=$total+100;
//$bolutil=$total;
//$bolsob=$tboletas-$total;


$sql = $db->get_row("SELECT COUNT(*) AS total FROM `votos`");


$printer -> feed();
$printer -> text('Codígos entregados.....:'.$sql->total."\n");
//$printer -> text('Boletas Utilizadas...:'.strval($bolutil)."\n");
//$printer -> text('Boletas Sobrantes....:'.strval($bolsob)."\n");
$printer -> text("\n");
$printer -> text("\n");
$printer -> text("\n");
$printer -> selectPrintMode(Printer::MODE_DOUBLE_WIDTH);
$printer -> text("FIRMAS:\n");
$printer -> text("\n");
for($i=0;$i<=10;$i++){
    $printer -> text("____________________\n");
    $printer -> text("\n");
}
$printer -> selectPrintMode();
$printer -> text("\n");
/*
  Imprime pie de página
*/

$printer->setJustification(Printer::JUSTIFY_CENTER);
$printer->text("Muchas gracias por votar con nosotros\n");
$printer->text("En Internet  www.iec.org.mx\n");
$printer->text("soporte: soporte@iec.org.mx");
$printer -> selectPrintMode();


/*Alimentamos el papel 3 veces*/
$printer->feed(3);

/*
  Cortamos el papel. Si nuestra impresora
  no tiene soporte para ello, no generará
  ningún error
*/
$printer->cut();

/*
 Si es punto de Venta.
  Por medio de la impresora mandamos un pulso.
  Esto es útil cuando la tenemos conectada
  por ejemplo a un cajón
*/
//$printer->pulse();

/*
  Para imprimir realmente, tenemos que "cerrar"
  la conexión con la impresora. Recuerda incluir esto al final de todos los archivos
*/


$printer->close();


header("location: imprimir.php"); 

function fecha(){

    $fecha=getdate();

      switch($fecha['mon']){

          case 1:$mes='Enero';break;

          case 2:$mes='Febrero';break;

          case 3:$mes='Marzo';break;

          case 4:$mes='Abril';break;

          case 5:$mes='Mayo';break;

          case 6:$mes='Junio';break;

          case 7:$mes='Julio';break;

          case 8:$mes='Agosto';break;

          case 9:$mes='Septiembre';break;

          case 10:$mes='Octubre';break;

          case 11:$mes='Noviembre';break;

          case 12:$mes='Diciembre';break;     

      }

          switch($fecha['wday']){

          case 1:$dia='Lunes';break;

          case 2:$dia='Martes';break;

          case 3:$dia='Miercoles';break;

          case 4:$dia='Jueves';break;

          case 5:$dia='Viernes';break;

          case 6:$dia='Sabado';break;

          case 7:$dia='Domingo';break;  

      }

    $hora=date("H:i:s");

    $sfecha=$dia." ".$fecha['mday'].", de ".$mes." de ".$fecha['year'];

    $sfecha.="  ".$hora;

    return $sfecha;

}
?>