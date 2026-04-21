<?php
 //$guapo=$_POST['guapo1'];
 //$poderoso=$_POST['poderoso1'];
 $poderes=$_GET['poderes'];
 $comida=$_GET['comida'];


 //echo $guapo." es guapo pero ".$poderoso." es poderoso y los dos comen ".$comida;

 echo "Javier le gista comer ".$comida;

 $menu=$_GET['menu'];
 switch($menu){
    case 'grafica': include 'grafica.php';
    break;
    case 'usuarios': include 'usuarios.php';
    break;
 }
?>