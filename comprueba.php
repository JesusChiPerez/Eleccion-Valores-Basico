<?php
session_start();
//include_once('./conecta.php');
include_once('./config.php');
$codigo=$_POST['codigo'];
$codigoNumero=substr($codigo, 4, 4);
//echo $codigoNumero;
?>

<script src="./js/jquery_min.js"></script>
<script type="text/javascript">
 function getAjax() {
  $.ajax({
            type: "GET",
            url: "http://<?php echo $server ?>/<?php echo $carpetaRemota ?>/comprobar.php?codigo=<?php echo $codigoNumero ?>&jsoncallback=?",
            
            //data: 'codigo=' + codigo,
            dataType: 'json',
            success: function(result) { 
              console.log('sucesss!!!!');              
                console.log('resultado' + result.status);
                if (result.status == 'ok') {
                    console.log('success');
                    document.location.href = "eleccion.php?codigo="+result.codigo;
                } else {
                	document.location.href = "error.php";
                    //alert('Error, llame a soporte');
                }
            }
        });
								}	
                      
</script>
<?php



if($codigoNumero=='0000')
{  
header("location: variables.php");
//header("location: variablesh.php");
}
else if($codigoNumero=='9999')
{
//$sql = $db->("SELECT codigo FROM")	
header("location: variablesCierra.php");
}
else if($codigoNumero=='7777')
{
header("location: ticketReimprime.php");	
}
else if($codigoNumero==''){
//header("location: index.php");
   header("location: error.php");
}
else{	//echo "me fui al else";
?>
<script>
getAjax();
</script>
<?php
	

	}


?>
