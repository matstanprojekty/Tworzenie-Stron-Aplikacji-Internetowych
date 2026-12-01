<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <title>Weterynarz</title>
    <link rel="stylesheet" href="weterynarz.css">
</head>
<body>
    <section id="baner">
        <h1>GABINET WETERYNARYJNY</h1>
    </section>

    <section id="lewy">
        <h2>PSY</h2>
        <h2>KOTY</h2>
    </section>

    <section id="srodkowy">
        <h2>SZCZEGÓŁOWA INFORMACJA O ZWIERZĘTACH</h2>
    </section>

    <section id="prawy">
        <h2>WETERYNARZ</h2>
        <a href="logo.jpg"><img src="logo-mini.jpg" alt="logo"></a>
        <p>Krzysztof Nowakowski, lekarz weterynarii</p>
        
        <h2>GODZINY PRZYJĘĆ</h2>
        <table>
            <tr>
                <td>Poniedziałek</td>
                <td>15:00 - 19:00</td>
            </tr>
            <tr>
                <td>Wtorek</td>
                <td>15:00 - 19:00</td>
            </tr>
        </table>
    </section>

    <script>
        const srodkowy = document.getElementById("srodkowy");

        srodkowy.addEventListener("click", function() {
            srodkowy.style.backgroundColor = "red";
        });

        srodkowy.addEventListener("dblclick", function() {
            srodkowy.style.backgroundColor = "rgb(184, 168, 169)";
        });
    </script>
</body>
</html>
