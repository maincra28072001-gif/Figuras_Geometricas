<?php

$base = $_POST['base'];
$altura = $_POST['altura'];

$area = $base * $altura;
$perimetro = 2 * ($base + $altura);

echo "<h2>Resultados</h2>";
echo "Base: " . $base . "<br>";
echo "Altura: " . $altura . "<br>";
echo "Área: " . $area . "<br>";
echo "Perímetro: " . $perimetro;

?>
