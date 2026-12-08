<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Mateusz">
    <title>Skrypty</title>
</head>
<body>

<form action="skrypty_input.php" method="get">
    Podaj a: <input type="text" name="litera_a"> <br>
    Podaj b: <input type="text" name="litera_b"> <br>
    Podaj c: <input type="text" name="litera_c"> <br>
    <input type="submit" value="Wyślij">
    <input type="reset" value="Wyczyść">
</form> 

    <?php
    if (empty($_GET)) {
        echo "Wprowadź argumenty";
    } else {
        $x = $_GET['litera_a'];
        $y = $_GET['litera_b'];
        $z = $_GET['litera_c'];

        echo "Wpisane wartości: $x , $y , $z";
    }
    ?>
</body>
</html>
