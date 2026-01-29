<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h2>Klassen en Objecten</h2>
<?php
        
class Persoon
{
    public $voornaam;
    public $achternaam;
    public $tussennaam;

    // Constructor
    public function __construct($voornaam = "", $tussennaam = "", $achternaam = "")
    {
        $this->voornaam = $voornaam;
        $this->tussennaam = $tussennaam;
        $this->achternaam = $achternaam;
    }


    public function volledigeNaam()
    {
        return "Mijn volledige naam is {$this->voornaam} {$this->achternaam} {$this->tussennaam}";
    }
}

$persoon1 = new Persoon("Arda", "Ozkaya", "Cahit");

echo $persoon1->volledigeNaam();

?>
</body>
</html>
