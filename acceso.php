<?php
session_start();
echo $_SESSION['codigo'];

// Guardar la opción seleccionada
if (isset($_POST['c01'])) {
  $_SESSION['OP1'] = '1';
} elseif (isset($_POST['c02'])) {
  $_SESSION['OP1'] = '2';
} elseif (isset($_POST['c03'])) {
  $_SESSION['OP1'] = '3';
} elseif (isset($_POST['c04'])) {
  $_SESSION['OP1'] = '4';
} elseif (isset($_POST['c05'])) {
  $_SESSION['OP1'] = '5';
} elseif (isset($_POST['c06'])) {
  $_SESSION['OP1'] = '6';
} elseif (isset($_POST['c07'])) {
  $_SESSION['OP1'] = '7';
}

echo 'session ' . $_SESSION['OP1'];

// Redirección según la opción seleccionada
if (
  isset($_POST['c01']) ||
  isset($_POST['c02']) ||
  isset($_POST['c03']) ||
  isset($_POST['c05']) ||
  isset($_POST['c06']) ||
  isset($_POST['c07'])
) {
  header("Location: pregunta2.php");
  exit;
} elseif (isset($_POST['c04'])) {
  header("Location: pregunta8.php");
  exit;
}
?>
