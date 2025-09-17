<?php
session_start();
?>
<script src="./js/jquery_min.js"></script>
<?php
//echo $_SESSION['codigo'];
// Para checar en pantalla los errores que puedan surgir, en producción se pueden comentar estas líneas.
error_reporting(E_ALL);
ini_set('display_errors', '0');

include ('conecta.php');
include('config.php');


// CODIGO PARA SACAR EL REGISTRO SELECCIONADO PARA REIMPRIME EN UN ARCHIVO DE TEXTO
  
  $file = fopen("reimprime.txt", "r");

while(!feof($file)) {

//echo fgets($file). "<br />";
$seleccion = fgets($file);
$seleccion = trim($seleccion);
//$seleccion = eregi_replace("[\n|\r|\n\r|\t|\0|\x0B]", "",$seleccion);
//echo($seleccion); 

}

fclose($file);
//////////////////////////


foreach ($_POST as $clave => $valor) {
  $i++;
  //echo "<br>el valor $clave es : $valor <br>";
  $valores = $valores."O".$i.' = '.$valor.',';
}

$valores = trim($valores,',');

//$nombres = ''
//echo $valores;

// Ruta del Autoload.php
require __DIR__ . '/autoload.php'; 
//require('autoload.php');
use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
/*
Poner el nombre de la Impresora, recuerda que debes compartirla
	desde el panel de control
*/

$nombre_impresora = "EPSON TM-T20II"; 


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
	$logo = EscposImage::load("resources/BANNER.png", true);
    $printer->bitImage($logo);
}catch(Exception $e){ /*No hacemos nada si hay error*/}

/*
   imprime un encabezado
*/
$printer->setJustification(Printer::JUSTIFY_CENTER);
//$printer->text("INSTITUTO ELECTORAL DE COAHUILA" . "\n");
//$printer -> text("\n");
//$printer -> text("\n");
$printer->setReverseColors(true);
$printer -> setTextSize(2, 3);
//$text="APERTURA";
//$printer->text($text. "\n");
//$printer -> text("\n");
$printer -> setTextSize(1, 2);
$printer->setReverseColors(false);
$text=$titulo;
$printer->text($text. "\n");
$printer -> text("\n");
$text=$subtitulo;
$printer->text($text, "\n");
//$printer -> text("\n");
$printer -> setTextSize(1, 1);
//$printer -> setTextSize(1, 1);
$printer->setReverseColors(true);
$printer -> selectPrintMode();
#La fecha también
//$printer -> text("\n");
//$printer -> text(fecha() . "\n");
//$printer -> text("\n");
//$printer->text(date("Y-m-d H:i:s") . "\n");

/*
	Imprime las opciones seleccionadas
*/
  $printer -> setTextSize(2, 2);
    $printer -> text("\n");
    $printer -> text("\n");


  if($seleccion == '1'){
  $resp1 = $nombre1; 
   }
  
  if($seleccion == '2'){
  $resp2 = $nombre2; 
   }
   
  if($seleccion == '3'){
  $resp3 = $nombre3; 
   }

   if($seleccion == '4'){
  $resp4 = $nombre4; 
   }

   if($seleccion == '5'){
  $resp5 = $nombre5; 
   }

   if($seleccion == '6'){
  $resp6 = $nombre6; 
   }

   if($seleccion == '7'){
  $resp7 = $nombre7; 
   }

   if($seleccion == '8'){
  $resp8 = $nombre8; 
   }

   if($seleccion == '9'){
  $resp9 = $nombre9; 
   }

  
   if($resp1<>''){
   $printer->text($resp1."\n");
   }
   if($resp2<>''){
   $printer->text($resp2."\n");
   }
   if($resp3<>''){
   $printer->text($resp3."\n");
   }
   if($resp4<>''){
   $printer->text($resp4."\n");
   }
   if($resp5<>''){
   $printer->text($resp5."\n");
   }
   if($resp6<>''){
   $printer->text($resp6."\n");
   }
   if($resp7<>''){
   $printer->text($resp7."\n");
   }
   if($resp8<>''){
   $printer->text($resp8."\n");
   }
   if($resp9<>''){
   $printer->text($resp9."\n");
   }
 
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
  $printer->setReverseColors(false);
$printer -> setTextSize(1, 1);

$printer->setJustification(Printer::JUSTIFY_CENTER);
#La fecha también
$printer -> text("\n");
$printer -> text(fecha() . "\n");
$printer -> text("\n");
$printer->text("Gracias por participar\n");
$printer -> selectPrintMode();


/*Alimentamos el papel 3 veces*/
$printer->feed(1);

/*
	Cortamos el papel. Si nuestra impresora
	no tiene soporte para ello, no generará
	ningún error
*/
$printer->cut();



$printer->close();

header("location: index.php");

//session_destroy();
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

//    $sfecha.="  ".$hora;

    return $sfecha;

}
?>