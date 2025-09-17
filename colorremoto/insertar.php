<?php
//$vars = get_defined_vars();  
//print_r($vars);
include ('conecta.php');


$codigo=$_GET['codigo'];


if($_GET['op1']==1){
      $op1=1;
}else
{
      $op1=0;
}

if($_GET['op2']==1){
      $op2=1;
}else
{
      $op2=0;
}

if($_GET['op3']==1){
      $op3=1;
}else
{
      $op3=0;
}

if($_GET['op4']==1){
      $op4=1;
}else
{
      $op4=0;
}

if($_GET['op5']==1){
      $op5=1;
}else
{
      $op5=0;
}

if($_GET['op6']==1){
      $op6=1;
}else
{
      $op6=0;
}

if($_GET['op7']==1){
      $op7=1;
}else
{
      $op7=0;
}

if($_GET['op8']==1){
      $op8=1;
}else
{
      $op8=0;
}

if($_GET['op9']==1){
      $op9=1;
}else
{
      $op9=0;
}


if($_GET['op10']==1){
      $op10=1;
}else
{
      $op10=0;
}

if($_GET['op11']==1){
      $op11=1;
}else
{
      $op11=0;
}

if($_GET['op12']==1){
      $op12=1;
}else
{
      $op12=0;
}

if($_GET['op13']==1){
      $op13=1;
}else
{
      $op13=0;
}

if($_GET['op14']==1){
      $op14=1;
}else
{
      $op14=0;
}

if($_GET['op15']==1){
      $op15=1;
}else
{
      $op15=0;
}


if($_GET['op16']==1){
      $op16=1;
}else
{
      $op16=0;
}


if($_GET['op17']==1){
      $op17=1;
}else
{
      $op17=0;
}



if($_GET['op18']==1){
      $op18=1;
}else
{
      $op18=0;
}

if($_GET['op19']==1){
      $op19=1;
}else
{
      $op19=0;
}


if($_GET['op20']==1){
      $op20=1;
}else
{
      $op20=0;
}


if($_GET['op21']==1){
      $op21=1;
}else
{
      $op21=0;
}

if($_GET['op22']==1){
      $op22=1;
}else
{
      $op22=0;
}

if($_GET['op23']==1){
      $op23=1;
}else
{
      $op23=0;
}

if($_GET['op24']==1){
      $op24=1;
}else
{
      $op24=0;
}



//$vars = get_defined_vars();  
//print_r($vars);

      $sql = "UPDATE votos SET 
      O1='$op1', 
      O2='$op2', 
      O3='$op3', 
      O4='$op4', 
      O5='$op5', 
      O6='$op6', 
      O7='$op7', 
      O8='$op8', 
      O9='$op9', 
      O10='$op10', 
      O11='$op11',
      O12='$op12', 
      O13='$op13', 
      O14='$op14', 
      O15='$op15', 
      O16='$op16', 
      O17='$op17', 
      O18='$op18', 
      O19='$op19', 
      O20='$op20', 
      O21='$op21', 
      O22='$op22', 
      O23='$op23', 
      O24='$op24', 
      O25='$op25', 
      O26='$op26', 
      O27='$op27', 
      O28='$op28', 
      O29='$op29', 
      O30='$op30', 
      O31='$op31', 
      O32='$op32', 
      O33='$op33', 
      usado = '1' ,date = now() WHERE id=$codigo";
                            
     $db->query($sql);

     //$db->debug();
  
$json = array();
$json['status']="ok"; 
$resultadosJson = json_encode($json); 
echo $_GET['jsoncallback'] . '(' . $resultadosJson . ');'; 

 ?>