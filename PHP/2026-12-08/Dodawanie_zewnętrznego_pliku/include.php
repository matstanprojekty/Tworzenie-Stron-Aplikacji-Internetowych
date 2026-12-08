<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Include</title>
</head>
<body>
    <?php
        echo "pierwszy" . "<br>";
        // include("tekst.php");
        @require("tekst1.php");
        echo "ostatni <br>"
    ?>

    // • include("plik.php") – dołącza plik. Jeśli plik nie istnieje, PHP wyświetli ostrzeżenie (Warning), ale wykonuje kod dalej (napis "ostatni" się pojawi). Stosuje się go do mniej ważnych elementów, np. stopki czy reklamy.

    • require("plik.php") – dołącza plik. Jeśli plik nie istnieje, PHP zgłasza błąd krytyczny (Fatal error) i przerywa działanie skryptu (napis "ostatni" się nie pojawi). Stosuje się go do kluczowych plików, np. połączenia z bazą danych.

    • Operator @ – postawiony przed instrukcją wycisza wyświetlanie błędów na ekranie.
</body>
</html>