<?php
session_start();
?>
<script src="./js/jquery_min.js"></script>
<?php
//echo $_SESSION['codigo'];T
// Para checar en pantalla los errores que puedan surgir, en producción se pueden comentar estas líneas.
error_reporting(E_ALL);
ini_set('display_errors', '0');

//include ('conecta.php');
include ('config.php');

$op1 = $_POST['c01'];
$op2 = $_POST['c02'];
$op3 = $_POST['c03'];
$op4 = $_POST['c04'];
$op5 = $_POST['c05'];
$op6 = $_POST['c06'];
$op7 = $_POST['c07'];
$opciones  = 7;

$i=0;

// CODIGO PARA GRABAR EL REGISTRO SELECCIONADO PARA REIMPRIME EN UN ARCHIVO DE TEXTO
if($op1 == '1'){
  $seleccion = "1"; 
   }
  if($op2 == '1'){
  $seleccion = "2"; 
   }
  if($op3 == '1'){
  $seleccion = "3"; 
   }
   if($op4 == '1'){
  $seleccion = "4"; 
   }
   if($op5 == '1'){
  $seleccion = "5"; 
   }
   if($op6 == '1'){
  $seleccion = "6"; 
   }
   if($op7 == '1'){
  $seleccion = "7"; 
   }


$file = fopen("reimprime.txt", "w");

fwrite($file, $seleccion);

//fwrite($file, "Otra más" . PHP_EOL);

fclose($file);
//////////////////////////


foreach ($_POST as $clave => $valor) {
  $i++;
  //echo "<br>el valor $clave es : $valor <br>";
  $valores = $valores."O".$i.' = '.$valor.',';
}

$valores = trim($valores,',');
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
  la imagen que uso es logoiec_pm1.png de 400 x 152 pixeles.
*/

# Vamos a alinear al centro lo próximo que imprimamos
$printer->setJustification(Printer::JUSTIFY_CENTER);

/*
    Cargar e imprimir el logo
*/

/*
try{
  $logo = EscposImage::load("img/1/baner.jpg", true);
    $printer->bitImage($logo);
}catch(Exception $e){ /*No hacemos nada si hay error}
*/
/*
   imprime un encabezado
*/
$printer->setJustification(Printer::JUSTIFY_CENTER);
$printer->text("INSTITUTO ELECTORAL DEL ESTADO DE CAMPECHE" . "\n");

$printer -> text("\n");
$printer->setReverseColors(true);
$printer -> setTextSize(2, 3);
//$text="APERTURA";
//$printer->text($text. "\n");
//$printer -> text("\n");
$printer -> setTextSize(2, 3);
$printer->setReverseColors(false);
//$text="Elección de la Presidencia y Secretaría de Academia";
$printer->text("\n");
//$text="Periodo 2019-2021";
//$printer->text($subtitulo1."\n");
$printer -> setTextSize(1, 1);
$printer->setReverseColors(true);
$printer -> selectPrintMode();
#La fecha también
//$printer -> text("\n");
//$printer -> text(fecha() . "\n");
//$printer -> text("\n");
//$printer->text(date("Y-m-d H:i:s") . "\n");

                $printer->setJustification(Printer::JUSTIFY_CENTER);
  $printer -> setTextSize(1, 2);
                $printer->text("\n== VALORES DE LA DEMOCRACIA ==\n");
/*
  Imprime las opciones seleccionadas
*/
$printer->setReverseColors(false);
    $printer -> text("\n");
    $printer -> text("\n");


  if($op1 == '1'){
  $printer -> setTextSize(1, 2);
  $resp1 = $nombre1; 
  $printer->text($resp1."\n");

   }
  if($op2 == '1'){
  $printer -> setTextSize(1, 2);
  $resp2 = $nombre2; 
   $printer->text($resp2."\n");
   }
  if($op3 == '1'){
  $printer -> setTextSize(1, 2);
  $resp3 = $nombre3; 
  $printer->text($resp3."\n");
   }
     if($op4 == '1'){
  $printer -> setTextSize(1, 2);
  $resp4 = $nombre4; 
  $printer->text($resp4."\n");

   }
   if($op5 == '1'){
  $printer -> setTextSize(1, 2);
  $resp5 = $nombre5; 
  $printer->text($resp5."\n");

   }
   if($op6 == '1'){
  $printer -> setTextSize(1, 2);
  $resp6 = $nombre6; 
  $printer->text($resp6."\n");

   }
   if($op7 == '1'){
  $printer -> setTextSize(1, 2);
  $resp7 = $nombre7; 
  $printer->text($resp7."\n");

   }

 
  $printer->setReverseColors(false);
$printer -> setTextSize(1, 1);
$printer -> text("\n");
$printer->setJustification(Printer::JUSTIFY_CENTER);
#La fecha también
$printer -> text("\n\n");
$printer -> text(fecha() . "\n");
$printer -> text("\n");
$printer->text("¡Gracias por participar!");
$printer -> selectPrintMode();


/*Alimentamos el papel 3 veces*/
$printer->feed(3);

/*
  Cortamos el papel. Si nuestra impresora
  no tiene soporte para ello, no generará
  ningún error
*/
$printer->cut();

?>
<script type="text/javascript">
  $(document).ready(function() {
    
  
  function sleep(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
                      }

  async function demo() {
  console.log('Taking a break...');
  await sleep(1000);
  console.log('Two seconds later');
  self.parent.location = 'imprimir.php';
                }

  $.ajax({
            type: "GET",
            url: "http://<?php echo $server ?>/<?php echo $carpetaRemota ?>/insertar.php?op1=<?php echo $op1 ?>
                                                                &op2=<?php echo $op2 ?>
                                                                &op3=<?php echo $op3 ?>
                                                                &op4=<?php echo $op4 ?>
                                                                &op5=<?php echo $op5 ?>
                                                                &op6=<?php echo $op6 ?>
                                                                &op7=<?php echo $op7 ?>
                                                                &codigo=<?php echo $_GET['codigo']; ?>
                                                                &jsoncallback=?",
            //data: 'codigo=' + codigo,
            dataType: 'json',
            success: function(result) { 
              console.log('sucesss!!!!');              
                console.log('resultado' + result.status);
                if (result.status == 'ok') {
                    console.log('success');
                    <?php
                    $printer->close();
                    //header("location: imprimir.php");

                    ?>
                   demo();
                   impresiones();
                    //window.location.href = 'imprimir.php';
                    //header("location: imprimir.php");
                } else {
                    alert('Error, llame a soporte');
                }
            }
        });
   async function impresiones(){
    $.ajax({
          type: "GET",
            url: "http://<?php echo $server ?>/<?php echo $carpetaRemota ?>/impresiones.php?urna=<?php echo $urna ?>
                                                                &jsoncallback=?",
            dataType: 'json',
            success: function(result) { 
              console.log('sucesss!!!!');              
                console.log('resultado' + result.status);
            }
  })
                      };
                      });
</script>
<?php
//$printer->close();

//header("location: imprimir.php");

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