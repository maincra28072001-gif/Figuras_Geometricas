<?php

// Recibir dato del formulario
$lado = $_POST['lado'];

// Variables y fórmulas
$area = $lado * $lado;
$perimetro = 4 * $lado;

// Mostrar resultados
echo "Lado: " . $lado . "<br>";
echo "Área: " . $area . "<br>";
echo "Perímetro: " . $perimetro;

?>
