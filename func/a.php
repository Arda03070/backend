<?php

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Functies Opdrachten</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <h1>PHP Functies Opdrachten</h1>

    <?php

    function volledigeNaam(
        $voornaam,
        $tussenvoegsel,
        $achternaam,
        $leeftijd,
        $woonplaats,
        $beroep,
        $hobby,
        $telefoonnummer,
        $adres,
        $postcode
    ) {
        return "Mijn naam is: $voornaam $tussenvoegsel $achternaam<br>
                Mijn leeftijd is: $leeftijd<br>
                Mijn adres is: $adres<br>
                Mijn postcode is: $postcode<br>
                Mijn woonplaats is: $woonplaats<br>
                Mijn beroep is: $beroep<br>
                Mijn hobby is: $hobby<br>
                Mijn telefoonnummer is: $telefoonnummer<br><br>";
    }

    echo volledigeNaam(
        "Arda Cahit",
        "de",
        "ozkaya",
        17,
        "Utrecht",
        "Leerling",
        "Gamen",
        "0612345678",
        "Kasaaidreef 35",
        "3564AS"
    );

    function berekening($getal1, $getal2, $operator) {
        switch ($operator) {
            case '+':
                return "De som van $getal1 + $getal2 = " . ($getal1 + $getal2) . "<br>";
            case '-':
                return "Het verschil van $getal1 - $getal2 = " . ($getal1 - $getal2) . "<br>";
            case 'x':
                return "Het product van $getal1 x $getal2 = " . ($getal1 * $getal2) . "<br>";
            case '/':
                return "Het quotiënt van $getal1 / $getal2 = " . ($getal1 / $getal2) . "<br>";
            default:
                return "Ongeldige operator!<br>";
        }
    }

    echo berekening(4, 5, '+');
    echo berekening(4, 5, '-');
    echo berekening(4, 5, 'x');
    echo berekening(4, 5, '/');

    function grootsteGetal($array) {
        $max = $array[0];

        foreach ($array as $waarde) {
            if ($waarde > $max) {
                $max = $waarde;
            }
        }

        return "Het grootste getal uit het array is: $max;<br><br>";
    }

    echo grootsteGetal([20, 3, 2, -23, 400]);

    function aantalLetters($naam, $letter) {
        $aantal = 0;
        $naamKlein = strtolower($naam);
        $letterKlein = strtolower($letter);

        for ($i = 0; $i < strlen($naamKlein); $i++) {
            if ($naamKlein[$i] === $letterKlein) {
                $aantal++;
            }
        }

        return "De letter " . strtoupper($letter) . " wordt $aantal keer gebruikt in de naam $naam.<br>";
    }

    echo aantalLetters('Arda Ozkaya ', 'a');

    ?>
</body>
</html>
