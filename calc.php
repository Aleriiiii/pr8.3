<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $c = (int)$_POST["c"];
    $d = (int)$_POST["d"];

    $sum = $c + $d;
    $product = $c * $d;
    $difference = $c - $d;

    if ($d != 0) {
        $division = $c / $d;
    } else {
        $division = "Ділення на нуль неможливе";
    }

    echo "<h2>Результати обчислень</h2>";
    echo "c = $c <br>";
    echo "d = $d <br><br>";

    echo "Сума: $sum <br>";
    echo "Добуток: $product <br>";
    echo "Різниця: $difference <br>";
    echo "Частка: $division <br>";
}

?>