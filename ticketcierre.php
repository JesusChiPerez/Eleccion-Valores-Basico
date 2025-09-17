<?php
// Mostrar errores (solo para desarrollo)
error_reporting(E_ALL);
ini_set('display_errors', '1');
date_default_timezone_set('America/Mexico_City');

// Autoload y librerías necesarias
require __DIR__ . '/autoload.php';
use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

// Función para formatear cadenas con utf8
mb_internal_encoding('utf-8');

// Función para dividir nombres largos en varias líneas
function wrapText($text, $width = 40) {
    return wordwrap($text, $width, "\n", true);
}

// Clase para las líneas de votación
class Linea {
    public function __construct($opcion, $votos) {
        $this->opcion = $opcion;
        $this->votos = $votos;
    }
}

// Conectar con la impresora
$nombre_impresora = "EPSON TM-T20II";
$connector = new WindowsPrintConnector($nombre_impresora);
$printer = new Printer($connector);

// Cargar e imprimir el logo
$printer->setJustification(Printer::JUSTIFY_CENTER);
try {
    $logo = EscposImage::load("img/1/baner.png", true);
    $printer->bitImage($logo);
} catch (Exception $e) {}

// Encabezado del ticket
$printer->setTextSize(2, 3);
$printer->setReverseColors(true);
$printer->text("\n\nACTA DE RESULTADOS\n");
$printer->setReverseColors(false);
$printer->setTextSize(1, 1);
$printer->text($titulo1 . "\n");
$printer->text("\n" . fecha() . "\n\n");

// Recepción de datos por POST
include('config.php');
$opciones  = $opcionesTotales1;

$codigos = $codigosTotales;

$op1 = $_POST['op1'];
$op2 = $_POST['op2'];
$op3 = $_POST['op3'];
$op4 = $_POST['op4'];
$op5 = $_POST['op5'];
$op6 = $_POST['op6'];
$op7 = $_POST['op7'];

$totalt = $_POST['total'];

// Inicializar resultados
$lineas = [];
$seccionActual = '';

// Separar e imprimir resultados por secciones
for ($i = 1; $i <= $opciones; $i++) {
    switch ($i) {
        case 1:
            if ($seccionActual !== 'Ciudad') {
                $printer->setJustification(Printer::JUSTIFY_CENTER);

$printer->setReverseColors(true);

$printer->setTextSize(1, 2);
                $printer->text("\n===== RESULTADOS DE RECUENTO DE VALORES =====\n\n\n");

$printer->setTextSize(1, 1);
$printer->setReverseColors(false);
                $seccionActual = 'Ciudad';
            }
            $texto = $nombre1; $votosop = $op1; break;
        case 2: $texto = $nombre2; $votosop = $op2; break;
        case 3: $texto = $nombre3; $votosop = $op3; break;
        case 4: $texto = $nombre4; $votosop = $op4; break;
        case 5: $texto = $nombre5; $votosop = $op5; break;
        case 6: $texto = $nombre6; $votosop = $op6; break;
        case 7: $texto = $nombre7; $votosop = $op7; break;
    }
    $lineas[] = new Linea($texto, $votosop);
}

// Imprimir resultados de cada línea con ajuste de texto
$printer->setJustification(Printer::JUSTIFY_LEFT);
foreach ($lineas as $linea) {
    $wrappedNombre = wrapText($linea->opcion);
    $printer->text($wrappedNombre . "\n");
    $printer->text(str_pad("Votos:", 30) . $linea->votos . "\n");
    $printer->text("------------------------------------------\n");
}

// Imprimir totales
$codrec = $codigosTotales;
$codutil = $totalt;
$codsob = $codrec - $codutil;

$opciones  = $opcionesTotales2;

$lineas = [];
$seccionActual = '';


// Imprimir totales
$printer->setJustification(Printer::JUSTIFY_CENTER);
$printer->setReverseColors(true);
$printer->setTextSize(1, 2);
$printer->text("\n\n\nTOTAL DE PARTICIPACIÓN: $codutil\n");

// Finalizar impresión
$printer->feed(3);
$printer->cut();
$printer->close();

function fecha() {
    $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    $dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
    $fecha = getdate();
    $dia = $dias[$fecha['wday']];
    $mes = $meses[$fecha['mon'] - 1];
    $hora = date("H:i:s");
    return "$dia {$fecha['mday']} de $mes de {$fecha['year']} $hora";
}
?>
