<?php
session_start();
include ('conecta.php');

// Generar un código aleatorio no usado
function generarCodigoNoUsado($db) {
    // Generar un código aleatorio en el rango IEC-0001 a IEC-2000
    $codigoAleatorio = 'IEC-' . str_pad(rand(1, 2099), 4, '0', STR_PAD_LEFT);
    $codigoNumeroAleatorio = substr($codigoAleatorio, 4, 4);

    // Consulta para verificar si el código ya fue usado
    $sql = "SELECT usado FROM votos WHERE id='$codigoNumeroAleatorio'";
    $user = $db->get_row($sql);

    // Si el código no está usado, lo retornamos
    if ($user && $user->usado == 0) {
        return $codigoNumeroAleatorio;
    } else {
        // Si el código ya está usado, intentamos con otro
        return generarCodigoNoUsado($db);
    }
}

// Obtener el estado del sistema
$sql = "SELECT activo FROM control WHERE id='1'";
$user = $db->get_row($sql);

if ($user->activo == 1) {
    // Si el sistema está activo, generar un código aleatorio no usado
    $codigoAleatorio = generarCodigoNoUsado($db);

    // Devolver el código aleatorio generado en el JSON
    $json = array();
    $json['status'] = "ok";
    $json['codigo'] = $codigoAleatorio;
    $resultadosJson = json_encode($json);
    echo $_GET['jsoncallback'] . '(' . $resultadosJson . ');'; 
} else {
    // Si el sistema no está activo, devolver un mensaje de error
    $json = array();
    $json['status'] = "nok";
    $json['codigo'] = $codigo;
    $resultadosJson = json_encode($json);
    echo $_GET['jsoncallback'] . '(' . $resultadosJson . ');'; 
}
?>
