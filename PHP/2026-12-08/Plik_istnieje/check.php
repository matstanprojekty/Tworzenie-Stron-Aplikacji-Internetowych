<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check</title>
</head>
<body>
    <?php
    $CzyPlikIstnieje = file_exists('test.php');
    if ($CzyPlikIstnieje) {
        echo "Plik istnieje";
    }
    else {
        echo "Nie istnieje";
    }
    ?>
</body>
</html>