<!DOCTYPE html>
<html >
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="./css/bootstrap.min.css">
  <link href="./css/imprimirxx.css" type="text/css" rel="stylesheet">
  <script src="./js/jquery.js"></script>
  <script src="./js/popper.min.js"></script>
  <script src="./js/bootstrap.min.js"></script>
</head>
<body>
<audio id="foobar" src="./mp3/comprobante.mp3" autoplay="true"></audio>
    <div class="row titulo">
        
          <img src="img/1/TITULO.png" class="img-fluid"  alt="">       
    </div>
    <br>
    <br>
  <div class="rowS"> 
    <div class="deslice"><b>No olvide su COMPROBANTE <br> Verifíquelo y por favor depositelo en la URNA</div>
  </div>
<br>
  <br><br><br>
  <div class="row h-100 justify-content-center align-items-center">
    <div class="row h-100 justify-content-center align-items-center"> <a href="index.php" id="bootle"> <img src="img/impresora.gif"  alt="" > </a></div>
  </div>

  <br>
    <br>
    <br>
    
    <br>
    <br>
  <div class="rowS1"> 
    
    <div class="deslice1"><b>¡Gracias por participar!</div>
  </div>


<?php
//sleep(1);
//header('Location: index.php'); 
?> 
<script type="text/javascript">
  var impresion = document.getElementById("foobar");
  function sleep(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

async function demo() {
  console.log('Taking a break...');
  await sleep(8000);
  console.log('Two seconds later');
  self.parent.location = './index.php';
}

demo();



  impresion.play();
</script>

<style type="text/css">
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
  font-size: 25px;
  display: flex;
  Stext-transform: uppercase;
  font-weight: bold;
  text-shadow: 2px 2px 2px #000;
  line-height: 1.5;
  padding: 5px;
  user-select: none;

}
.deslice1{  
  color: #FFF;
  z-index: 100;
  font-size: 30px;
  display: flex;
  Stext-transform: uppercase;
  font-weight: bold;
  text-shadow: 2px 2px 2px #000;
  line-height: 1.5;
  padding: 10px;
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
  border-radius: 16px;
  background-color: #000;
  margin-top: 7vw;
  user-select: none;
  width: 88%;
}

.rowS1{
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
  margin-bottom: 30px;
  user-select: none;
  width: 55%;
}

.btn{

  padding: 30px;
  display: fixed;
  border: 20px solid #fff;
  background-color: #fff;
  justify-content:  center;
  text-align: center;
  margin: auto;
  align-items: center;
  z-index: 100;

}

.img-fluid3:hover{
  border: 10px solid #000;
}

.img-fluid3 {

    object-fit: cover;

  padding: 30px;
  display: fixed;
  justify-content:  center;
  text-align: center;
  margin: auto;
  align-items: center;
  z-index: 101;
}

.UNI{

  
   color: #000;
   font-size: 50px;
  justify-content:  center;
  text-align: center;
  display: flex;
  margin: auto;
  align-items: center;
}



</style>