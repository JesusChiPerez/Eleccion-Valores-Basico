<?php
session_start();
include("config.php");
?>
<script src="./js/jquery_min.js"></script>

<script type="text/javascript">
  $(document).ready(function() {
  $.ajax({
            type: "GET",
            url: "http://<?php echo $server ?>/<?php echo $carpetaRemota ?>/cierre.php?&jsoncallback=?",
            //data: 'codigo=' + codigo,
            dataType: 'json',
            success: function(result) { 
              console.log('sucesss!!!!');              
                console.log('resultado' + result.status);
                if (result.status == 'ok') {
                    console.log(result);
                   // window.location.href = 'ticketApertura.php';
                   
                $.post("ticketcierre.php", {activo: result.activo, 
                    op1: result.op1,
                    op2: result.op2,
                    op3: result.op3,
                    op4: result.op4,
                    op5: result.op5,
                    op6: result.op6,
                    op7: result.op7,
                                                                     total: result.total}).done(function() {
                                                   window.location.href = 'index.php';
                                                   });



                } else {
                    //alert('Error, llame a soporte');
                }
            }
        });
                      });
</script>