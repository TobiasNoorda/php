
<?php
if (isset($_POST['bereken'])) {

    $aantal = $_POST['aantal'];

    // Controleer hier of het getal tussen 1 en 10 ligt


    // Bereken hier hoeveel knikkers overblijven


    // Toon hier het resultaat

}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Knikkers</title>
</head>
<body>

    <h1>Knikkers berekenen</h1>

    <form method="post" action="">
        <label>
            Hoeveel knikkers gooi je op?
            <input type="number" name="aantal" step="1" required>
        </label>

        <button type="submit" name="bereken">Bereken</button>
    </form>

</body>
</html>
