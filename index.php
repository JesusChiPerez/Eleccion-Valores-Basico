<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', '0');
include_once "config.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="./css/bootstrap.min.css">
   <link href="./css/indexccc.css" type="text/css" rel="stylesheet">
  <script src="./js/jquery.js"></script>
  <script src="./js/popper.min.js"></script>
  <script src="./js/bootstrap.min.js"></script>
  <style>
  .footer {
    position: absolute;
    bottom: 0;
    /*width: 100%; 
    height: 60px;*/
    line-height: 60px;
    background-color: #FFF;
}
#foobar { display: none }
</style>
</head>
<body>
<audio id="foobar" src="./mp3/Entrada.mp3" preload="auto"></audio>
  <div class="row titulo">
        
          <img src="img/1/TITULO.png" class="img-fluid t"  alt="">       
  </div>
  <br>
  <br>
  <br>
  <br>
 <div class="rowS"> <div class="deslice"><b>Deslice su CÓDIGO DE ACCESO por el LECTOR</div>
</div>
  <div class="row h-100 justify-content-center align-items-center">
  <form method="post" action="comprueba.php" id='form1' >
</div>
<br>
<div class="container-fluid">
    <div class="row h-100 justify-content-center align-items-center">
      <input type="text" id="codigo" name="codigo" style="position:absolute; border: none; border-color: transparent; border-bottom: 1px solid #fff; outline: none; color: #fff; text-color: white" class="scanner"    autofocus autocomplete="off"/>
    </div>

      <div class="row">
    
      <button type="submit" id="siVotar" name="siVotar" class="btn btn-primary-outline"> 
      <img src="img/codigo.gif" class="img-fluid3" alt=""> </button> 
        </div>
</div>

<div class="row h-100 justify-content-center align-items-center">
      <div id="inicializada" style="display:block" class="row h-100 justify-content-center align-items-center">
        <div class="UNI"> URNA NO INICIALIZADA</div>
      </div>
</div>

<div class="footer">
    <div class="container">
      <p  class="navbar-btn  btn pull-center" style="background-color: #000; color: white; font-weight: 900;">
      
      <span id="total" class="total">--</span> <br>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {  
            // Focus on load
            $('.scanner').focus();
            // Force focus
            $('.scanner').focusout(function(){
                $('.scanner').focus();
            });

            var bienvenido = document.getElementById("foobar");
            //bienvenido.play();

            //$('#total').text('VOTOS'); 
            // PARA MOSTAR EL MENSAJE DE URNA NO INICIALIZADA SI ES QUE NO SE A PASADO EL CODIGO DE APAERTURA
            $.ajax({
                type: "GET",
                url: "http://<?php echo $server ?>/<?php echo $carpetaRemota ?>/inicializada.php?jsoncallback=?",
                 dataType: 'json',
                success: function(data) {
                    //console.log(data[0]);
                    if(data[0]==0){
                      $("#inicializada").css("display", "block");
                      bienvenido.play();
                    }else{
                      $("#inicializada").css("display", "none");
                    }
                }
            }); 
            console.log('entre');
            $.ajax({ 
                type: "GET",
                url: "http://<?php echo $server ?>/<?php echo $carpetaRemota ?>/total.php?jsoncallback=?",
                dataType: 'json',
                success: function(data) {
                    console.log('data1= '+data[0]);
                    if(data[0]==0){ 
                      console.log('entre');
                    $('#total').text('VOTOS: '+data[0]);
                  }else{
                    console.log('else');
                    $('#total').text('VOTOS: '+data[0]);
                  }
                }
            });
            $.ajax({ 
                type: "GET",
                url: "http://<?php echo $server ?>/<?php echo $carpetaRemota ?>/total_impresiones.php?urna=<?php echo $urna ?>&jsoncallback=?",
                dataType: 'json',
                success: function(data) {
                    console.log('data3= '+data['total']);
                    if(data['total']==0){ 
                      console.log('entre');
                    $('#total_impresiones').text('IMPRESIONES: '+data['total']);
                  }else{
                    console.log('else');
                    var impresiones = (data['total'])*1;
                    $('#total_impresiones').text('IMPRESIONES: '+impresiones);
                  }
                }
            });                 
    });    
    </script>
  <style>  
  body{
  overflow: hidden;
  user-select: none;
}


.titulo{
  width: 98%;
  max-height: 13vw;
  margin-left: 1vw;
  margin-top: 1vw;
}
.navbar-btn{
  text-shadow: 1.3px 1.3px 1.3px #000;
}


.deslice{ 
  color: #FFF;
  z-index: 100;
  font-size: 30px;
  display: flex;
  Stext-transform: uppercase;
  font-weight: bold;
  text-shadow: 2px 2px 2px #000;
  line-height: 1;
  padding: 15px;
  user-select: none;

}

.rowS{
  border: transparent;
  position: relative;
  justify-content:  center;
  text-align: center;
  display: flex;
  margin: auto;
  align-items: center;
  z-index: 101;
  border-radius: 15px;
  background-color: #000;
  margin-bottom: 5vw;
  user-select: none;
  width: 95%;
}


.btn{
  z-index: 2;
  padding: 30px;
  display: fixed;
  border: 20px solid #fff;
  background-color: #fff;
  justify-content:  center;
  text-align: center;
  margin: auto;
  align-items: center;
  margin-top: -20px;

}


.img-fluid3 {
  z-index: 3;
  object-fit: cover;
  padding: 30px;
  display: fixed;
  justify-content:  center;
  text-align: center;
  margin: auto;
  align-items: center;
}

#votar{
  text-transform: uppercase;
  font-weight: bold;
  text-shadow: 2px 2px 2px #000;
}

.UNI{

  /*urna no localizada*/
   font-size: 38px;
  justify-content:  center;
  text-align: center;
  display: flex;
  margin: auto;
  align-items: center;
  text-transform: uppercase;
  font-weight: bold;
  text-shadow: 1px 1px 1px #000;
  color: #000;
  user-select: none;
}
</style>



