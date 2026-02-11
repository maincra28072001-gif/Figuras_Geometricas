<?php

$base = $_POST['base'];
$altura = $_POST['altura'];
$lado1 = $_POST['lado1'];
$lado2 = $_POST['lado2'];
$lado3 = $_POST['lado3'];

$area = ($base * $altura) / 2;
$perimetro = $lado1 + $lado2 + $lado3;

echo "Base: " . $base . "<br>";
echo "Altura: " . $altura . "<br>";
echo "Área: " . $area . "<br>";
echo "Perímetro: " . $perimetro;

?>
