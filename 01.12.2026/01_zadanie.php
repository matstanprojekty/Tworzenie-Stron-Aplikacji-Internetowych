<?php
$imie = "Mateusz";
$nazwisko = "Nowak";
$miasto = "Katowice";
$rokStartu = 2025;
$obecnyRok = 2026;

$lataNauki = $obecnyRok - $rokStartu;
echo "<h2>Wizytówka</h2>";
echo "<p>Imię i nazwisko: $imie $nazwisko<br>";
echo "Miasto: $miasto<br>";
echo "Uczę się porgramowania już $lataNauki rok/lat.</p>";