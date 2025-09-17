<?php
session_start();
//echo "CODIGO= ".$_SESSION['codigo'];
$codigo = $_GET['codigo'];
//$_SESSION['codigo'] = $codigo;
//echo $codigo;
include_once('config.php');

?>
<head>
  <title></title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="./css/bootstrap.min.css">
  <link href="./css/eleccionccx.css" rel="stylesheet" style type="text/css">
  <script src="./js/jquery_min.js"></script>
  <script src="./js/popper.min.js"></script>
  <script src="./js/bootstrap.min.js"></script>
</head>

<body>
     <audio id="foobar" src="./mp3/toque.mp3" autoplay="true"></audio>
    <audio id="clic" src="./mp3/CLICK.WAV" autoplay="true"></audio>
    
    <div class="row titulo">
        
          <img src="img/1/TITULO.png" class="img-fluid"  alt="">       
    </div>
    <br>   
    <br>
    <div class="rowS no-gutter"> 
        <div class="deslice">
            <b>¿Cuál es el valor que más practicas?  <br>- <br>Toque la opción de su preferencia, despues oprima VOTAR</div>
    </div>
    <br>
    <br>
    <br>
<form method="post" action="ticketVoto.php?codigo=<?php echo $codigo ?>" id='form1' name="form1">



<div class="container scroll-container">
  <div class="row justify-center">
    <div class="col-md-6 clip">
      <input type="checkbox" id="c01" name="c01" value="1" style="display:none" />
      <label for="c01">
        <img src="img/1/CD01.png" id="i01" name="i01" alt="" class="img-fluid" style="background-color:#fff;" onclick="procesa(this)" height="150" width="200">
      </label>
    </div>
    <div class="col-md-6 clip">
      <input type="checkbox" id="c02" name="c02" value="1" style="display:none" />
      <label for="c02">
        <img src="img/1/CD02.png" id="i02" name="i02" alt="" class="img-fluid" style="background-color:#fff;" onclick="procesa(this)" height="150" width="200">
      </label>
    </div>
  </div>

  <div class="row justify-center">
    <div class="col-md-6 clip">
      <input type="checkbox" id="c03" name="c03" value="1" style="display:none" />
      <label for="c03">
        <img src="img/1/CD03.png" id="i03" name="i03" alt="" class="img-fluid" style="background-color:#fff;" onclick="procesa(this)" height="150" width="200">
      </label>
    </div>
    <div class="col-md-6 clip">
      <input type="checkbox" id="c04" name="c04" value="1" style="display:none" />
      <label for="c04">
        <img src="img/1/CD04.png" id="i04" name="i04" alt="" class="img-fluid" style="background-color:#fff;" onclick="procesa(this)" height="150" width="200">
      </label>
    </div>
  </div>
 <div class="row justify-center">
    <div class="col-md-6 clip">
      <input type="checkbox" id="c05" name="c05" value="1" style="display:none" />
      <label for="c05">
        <img src="img/1/CD05.png" id="i05" name="i05" alt="" class="img-fluid" style="background-color:#fff;" onclick="procesa(this)" height="150" width="200">
      </label>
    </div>
    <div class="col-md-6 clip">
      <input type="checkbox" id="c06" name="c06" value="1" style="display:none" />
      <label for="c06">
        <img src="img/1/CD06.png" id="i06" name="i06" alt="" class="img-fluid" style="background-color:#fff;" onclick="procesa(this)" height="150" width="200">
      </label>
    </div>
  </div>

  <div class="row justify-center">
    <div class="col-md-6 clip">
      <input type="checkbox" id="c07" name="c07" value="1" style="display:none" />
      <label for="c07">
        <img src="img/1/CD07.png" id="i07" name="i07" alt="" class="img-fluid" style="background-color:#fff;" onclick="procesa(this)" height="150" width="200">
      </label>
    </div>
  </div>
</div>

<br>
<br>
<br>
<!--boton de votar-->
<div class="row5 no-gutter">

  <input type="image" src="img/1/VOTAR3.png" id="votar" name="votar" onClick="playSound(this)"  >
  

</div>
</form>
<script language="javascript">
  var toque = document.getElementById("foobar");
  toque.play();
  function playSound () {
    document.getElementById('clic').play();
    $("#votar").removeAttr("style").hide();
  }
    function procesa(opcion) {   
      //document.getElementById('clic').play();
      
                 var ttotal = $('input[type=checkbox]').length; console.log(ttotal);
                 var total = $('input[type=checkbox]:checked').length; console.log(total);
                 var icheck=opcion.id; console.log(icheck);
                 var archivo=document.getElementById(icheck).src;
                 var longitud=icheck.length;
                 var vnum=icheck.substring(1,longitud);
                 var vnumn=parseInt(vnum);
                 var ccheck = "c"+vnum;
                 vcheca=0;
                    for(i=1;i<=ttotal;i++){
                       nvar="c";if(i<10){nvar="c0"};
                         if(document.getElementById(nvar+i).checked==false){
                            vcheca=1} 
                    }   
        if (total<=0){
            console.log('numop comp >=: '+total);
                if(document.getElementById(ccheck).checked==false){ playSound();
                    var vdoc="img/1/CD"+vnum+"X.png";
                    document.getElementById(icheck).src=vdoc;
                }else{ playSound();
                    var vdoc="img/1/CD"+vnum+".png";
                    document.getElementById(icheck).src=vdoc;
                }
        }else{ //playSound();
                    var vdoc="img/1/CD"+vnum+".png";
                    document.getElementById(icheck).src=vdoc;
                    document.getElementById(ccheck).checked=true;
        }
        
        if (vcheca==1){
            document.getElementById("votar").style.display="block";
        }else{
            document.getElementById("votar").style.display="none";   
        }
     /*if(ucheck()==total){
          document.getElementById("votar").style.display="none";   
     }*/
        var uvalor=ucheck();
        console.log('uvalor: '+uvalor);
    if(uvalor==1){
          document.getElementById("votar").style.display="none";   
     }
               // $(this).toggleClass("on");                                              
}
    
    function ucheck(){
        uvcheca=0;
         for(i=0;i<document.form1.elements.length; i++){
               if((document.form1[i].type == 'checkbox') && (document.form1[i].checked)){
                      uvcheca++;
                 }
              } console.log('ultimo (++--) uvcheca:'+uvcheca);
        //if (uvcheca==1){uvcheca=0};
     return uvcheca;   
    }
  $('#form1').submit(function(){
    $("input[type='image']",this)
      .val("asdasd")
      .attr('disabled','disabled');
      return true;
  });
</script>
</div>

<style type="text/css">
#votar {
         display: none;
       }
footer {
    position: fixed;
    height: 100px;
    bottom: 0;
    width: 100%;
}

body{
    overflow: hidden;
    user-select: none;

      /*background-image: url('img/1/menu.png'); /* Cambia por tu ruta */
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      font-family: Arial, sans-serif;
      color: white;
      text-shadow: 1px 1px 2px black;
      text-align: center;
      padding-top: 50px;
    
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
    text-shadow: 2px 2px 2px #000000ff;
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
    background-color: #a0c4faff;
    margin-top: -10px;
  margin-top: 5vw;
    user-select: none;
    width: 98%;
}


.col-md-1{

    margin-left: 1vw;
}

.clip{
 /*clip-path:  inset(6px 56px 22px 28px);*/
}


#i01{
    user-select: none;
    margin-left: 0vw;
    height: 20vw;
    width: 47vw;
}
#i02{
    user-select: none;
    margin-left: 0vw;
    height: 20vw;
    width: 47vw;
}

#i03{
    user-select: none;
    margin-left: 0vw;
    height: 20vw;
    width: 47vw;
}
#i04{
    user-select: none;
    margin-left: 0vw;
    height: 20vw;
    width: 47vw;
}
#i05{
    user-select: none;
    margin-left: 0vw;
    height: 20vw;
    width: 47vw;
}

#i06{
    user-select: none;
    margin-left: 0vw;
    height: 20vw;
    width: 47vw;
}
#i07{
    user-select: none;
    margin-left: 0vw;
    height: 20vw;
    width: 47vw;
}
#i08{
    user-select: none;
    margin-left: -139px;
    height: 33vw;
    width: 50vw;
}

#i09{
    user-select: none;
    margin-left: 67vw;
    margin-top: -34vw;
    height: 33vw;
    width: 31vw;
}
.row5{
    border: transparent;
    background-color: #FFF;
    display: flex;
    justify-content: center;
    text-align: center;
    width: 100%;
    height: 120px;
    user-select: none;
    margin-left: 2.3vw;
}
    .scroll-container {
      max-height: 100vh;
      overflow-y: auto;
      padding: 20px;
    }
</style>
</body>
