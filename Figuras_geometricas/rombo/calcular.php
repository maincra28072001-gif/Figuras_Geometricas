<?php
$D=$_POST['D'];
$d=$_POST['d'];
$l=$_POST['lado'];

$area=($D*$d)/2;
$perimetro=4*$l;

echo "Área: $area <br>";
echo "Perímetro: $perimetro";
?>
