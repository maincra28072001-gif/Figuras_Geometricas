<?php
$l=$_POST['lado'];
$a=$_POST['apo'];

$perimetro=5*$l;
$area=($perimetro*$a)/2;

echo "Área: $area <br>";
echo "Perímetro: $perimetro";
?>
