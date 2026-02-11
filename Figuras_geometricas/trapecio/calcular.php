<?php
$B=$_POST['B'];
$b=$_POST['b'];
$h=$_POST['h'];
$l1=$_POST['l1'];
$l2=$_POST['l2'];

$area=(($B+$b)/2)*$h;
$perimetro=$B+$b+$l1+$l2;

echo "Área: $area <br>";
echo "Perímetro: $perimetro";
?>
