<?php
$produkt1 = 10;
$produkt2 = 20;
$produkt3 = 35;

$podsumowanie = $produkt1 + $produkt2 + $produkt3;

if ($podsumowanie > 50) {
    $podsumowanie = $podsumowanie - 10;
}

echo "Do zapłaty: $podsumowanie zł";