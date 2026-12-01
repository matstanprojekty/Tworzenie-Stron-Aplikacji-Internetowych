<?php
$punkty = 15;
echo "Liczba punktów: $punkty<br>";

if ($punkty >= 18) {
    echo "Ocena bardzo dobra";
} elseif ($punkty >= 10 && $punkty <= 17) {
    echo "Ocena dostateczna";
} else {
    echo "Do poprawy";
}