<!DOCTYPE html>
<html lang="pl-PL">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Formularz Mateusz Stańczyk</title>
        <link rel="stylesheet" href="style.css?v=3">
        <script src="script.js" defer></script>
    </head>
<body>
    <main class="strona">
        <header class="naglowek">
            <h1>Mateusz Stańczyk</h1>
            <div class="logo">
                <img src="logo.png" alt="Logo szkoły">
            </div>
        </header>
 
        <div class="zawartosc">
            <section class="kolumna-formularza" aria-labelledby="tytul-formularza">
                <form id="formularz" action="index.php" method="get">
                    <fieldset>
                        <legend id="tytul-formularza">Zakres i dzielnik</legend>
                        <div class="pole">
                            <label for="dolny">Dolny zakres</label>
                            <input id="dolny" type="number" name="dolny_zakres" required>
                        </div>
                        <div class="pole">
                            <label for="gorny">Górny zakres</label>
                            <input id="gorny" type="number" name="gorny_zakres" required>
                        </div>
                        <div class="pole">
                            <label for="dzielnik">Dzielnik</label>
                            <input id="dzielnik" type="number" name="dzielnik" required>
                        </div>
                    </fieldset>
                    <input class="przycisk-wyslij" type="submit" value="Wyślij">
                </form>
            </section>
 
            <section class="panel-klienta">
                <h1>Wyniki</h1>
                <div class="wyniki">
                    <?php
                        if (empty($_GET)) {
                            echo "<p>Wprowadź argumenty i kliknij Wyślij.</p>";
                        } else {
                            $x = (int)$_GET['dolny_zakres'];
                            $y = (int)$_GET['gorny_zakres'];
                            $z = (int)$_GET['dzielnik'];

                            if ($z === 0) {
                                echo "<p class=\"komunikat\">Nie można dzielić przez zero!</p>";
                            } elseif ($x > $y) {
                                echo "<p class=\"komunikat\">Dolny zakres nie może być większy od górnego!</p>";
                            } else {
                                $wynik = [];
                                for ($i = $x; $i <= $y; $i++) {
                                    if ($i % $z === 0) {
                                        $wynik[] = $i;
                                    }
                                }

                                echo "<p>Liczby podzielne przez <strong>$z</strong> z zakresu od <strong>$x</strong> do <strong>$y</strong>:</p>";
                                if (empty($wynik)) {
                                    echo "<p class=\"komunikat\">Brak liczb spełniających warunek.</p>";
                                } else {
                                    echo "<p id=\"wynik\">" . implode(", ", $wynik) . "</p>";
                                }
                            }
                        }
                    ?>
                </div>
            </section>
        </div>
 
        <footer class="stopka">Stopka</footer>
    </main>
</body>
</html>
