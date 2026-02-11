<?php
$b=$_POST['base'];
$h=$_POST['altura'];
$l=$_POST['lado'];

$area=$b*$h;
$perimetro=2*($b+$l);

echo "Área: $area <br>";
echo "Perímetro: $perimetro";
?>
