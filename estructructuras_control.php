<?php
// Extructura de control if
$edad = 20;
if ($edad >= 18) {
    echo "Eres mayor de edad.<br>";
} else {
    echo "Eres menor de edad.<br>";
}

// Extructura de control while
$contador = 1;
while ($contador <= 5) {
    echo "Número: $contador<br>";
    $contador++;
}

// Extructura de control foreach
$frutas = ["Manzana", "Banana", "Naranja"];
foreach ($frutas as $fruta) {
    echo "Fruta: $fruta<br>";
}
?>
