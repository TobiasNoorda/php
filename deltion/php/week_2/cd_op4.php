<?php

$merken = [
    "BMW" => ["bmw1.jpg", "bmw2.jpg"],
    "Audi" => ["audi1.jpg", "audi2.jpg"],
    "Ford" => ["ford1.jpg", "ford2.jpg"],
    "Mercedes" => ["mercedes1.jpg", "mercedes2.jpg"],
    "Volkswagen" => ["vw1.jpg", "vw2.jpg"]
];

if (isset($_POST['submit'])) {
    $gekozen = $_POST['merken'] ?? [];
}
?>

<!DOCTYPE html>
<html>
<body>

<h1>Kies een merk</h1>

<form method="POST">

    <select name="merken[]" multiple>
        <option value="BMW">BMW</option>
        <option value="Audi">Audi</option>
        <option value="Ford">Ford</option>
        <option value="Mercedes">Mercedes</option>
        <option value="Volkswagen">Volkswagen</option>
    </select>

    <button name="submit">Verzenden</button>

</form>

<?php
if (isset($_POST['submit'])) {
    foreach ($gekozen as $merk) {
        if (isset($merken[$merk])) {
            echo "<h2>$merk</h2>";

            foreach ($merken[$merk] as $foto) {
                echo "<img src='afbeeldingen/$foto' alt='Foto van $merk' width='200'>";
            }
        }
    }
}
?>

</body>
</html>