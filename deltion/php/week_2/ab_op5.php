<?php
$kleur = "white";

if (isset($_POST['submit'])) {
    $gekozenKleur = $_POST['kleur'];

    $kleuren = ['red', 'blue', 'green', 'yellow'];

    if (in_array($gekozenKleur, $kleuren)) {
        $kleur = $gekozenKleur;
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Kleurkiezer</title>
</head>

<body style="background-color: <?= $kleur ?>;">

    <form method="POST">
        <select name="kleur">
            <option value="red">Rood</option>
            <option value="blue">Blauw</option>
            <option value="green">Groen</option>
            <option value="yellow">Geel</option>
        </select>

        <button type="submit" name="submit">Verstuur</button>
    </form>

</body>
</html>