<?php
session_start();
//echo $_SESSION['codigo'];
// Para checar en pantalla los errores que puedan surgir, en producción se pueden comentar estas líneas.
error_reporting(E_ALL);
ini_set('display_errors', '0');

include ('conecta.php');
require __DIR__ . '/autoload.php'; 
//require('autoload.php');
use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
/*
Poner el nombre de la Impresora, recuerda que debes compartirla
	desde el panel de control
*/

$activo = "UPDATE  control  SET activo='0' WHERE id='1'";
$db->query($activo);
$db->debug();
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
	$logo = EscposImage::load("resources/Sec14.png", true);
    $printer->bitImage($logo);
}catch(Exception $e){ /*No hacemos nada si hay error*/}

/*
   imprime un encabezado
*/
$printer->setJustification(Printer::JUSTIFY_CENTER);
$printer -> setTextSize(2, 1);
$printer -> text("\n");
$printer -> text("\n");
$printer->text(" "."\n");
$printer -> text("\n");
$printer -> text("\n");
$printer->setReverseColors(true);
$printer -> setTextSize(2, 3);
$text="VERIFICA";
$printer->text($text. "\n");
$printer -> setTextSize(1, 1);
$printer->setReverseColors(false);
$printer -> selectPrintMode();

//$printer->text(date("Y-m-d H:i:s") . "\n");

//$codigoNumero=substr($codigo, 1, 2);
//echo "numero=".$codigoNumero;
/*
	Imprime las opciones seleccionadas
*/
  $printer -> setTextSize(1, 2);
    $printer -> text("\n");
    $printer -> text("\n");

  if($_POST['c01']=='1'){
  $texto = "Joseline Castillo Medellín"; }
  
  if($_POST['c02']=='1'){
  $texto = "Abdi Amisadai Velázquez";}
  
  if($_POST['c03']=='1'){
  $texto = "Alondra Guadalupe Rodríguez Muñoz";}
  
  if($_POST['c04']=='1'){
  $texto = "Paola Berenice Cabrera Morales";}
  
  if($_POST['c05']=='1'){
  $texto = "Galilea Sinahí Ruíz de la Cruz";}
 
  if($_POST['c06']=='1'){
  $texto = "Cristal Abigail Vargas Fuentes";}
  
  if($_POST['c07']=='1'){
  $texto = "Angela Rojas Juárez";}
  
  if($_POST['c08']=='1'){
  $texto = "Lesly Azeneth López Díaz";}
  
  if($_POST['c09']=='1'){
  $texto = "Ximena Díaz Medoza";}
 
  if($_POST['c10']=='1'){
  $texto = "Cindy Monserrath Escudero Tovar";}
  
  if($_POST['c11']=='1'){
  $texto = "Itzel Alejandra Zúñiga Llanas";}
  
   $printer->text($texto."\n");
/*
$printer -> setTextSize(2, 3);
$printer -> text("\n");
$printer -> text("\n");
$printer->text("OPCIÓN 1 "."\n");
$printer -> setTextSize(2, 3);
$printer -> text("\n");
$printer -> text("\n");
$printer->text("OPCIÓN 2 "."\n");*/

/*
	Imprime pie de página
*/
$printer -> setTextSize(1, 1);
$printer -> text("\n");
$printer -> text("\n");
$printer->setJustification(Printer::JUSTIFY_CENTER);
#La fecha también
$printer -> text("\n");
$printer -> text(fecha() . "\n");
$printer -> text("\n");
$printer->text("Equipo Verificado\n");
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
	la conexión con la impresora. Recuerda incluir esto al final de todos los archivos*/
//$printer->close();

//$db->query("INSERT INTI ");  
/// VAMOS A GRABAR EL REGISTRO ANTES DE IMPRIMIR ////



$printer->close();

header("location: imprimir.php");

// Funcion para dar formato a la Fecha y Hora de Impresión.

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