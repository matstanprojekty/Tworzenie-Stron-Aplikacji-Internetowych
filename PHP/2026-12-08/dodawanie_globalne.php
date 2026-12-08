<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodowanie</title>
</head>
<body>
    <?php
        $a = 10;
        $b = 20;

        function dodawanie() {
            $GLOBALS['suma'] = $GLOBALS['a'] + $GLOBALS['b'];
        }
        
        dodawanie();
        echo $suma;
    ?>
</body>
</html>
