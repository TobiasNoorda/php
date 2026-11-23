<?php

require_once __DIR__ . '/includes/msqlconect.php';
require_once __DIR__ . '/includes/msqlverander.php';

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="includes/main.css">
    <title>Fruitbeheer</title>
</head>

<body>
    <div id="main1">
        <form method="POST" action="">
            <input type="text" required name="naam" id="text" placeholder="name">
            <br>
            <input type="number" required name="sweetness" id="text" placeholder="sweetness">
            <br>
            <input type="text" required name="kleur" id="text" placeholder="kleur">
            <br>
            <button type="submit" name="submit">add</button>
        </form>
    </div>


    <form method="POST" action="">
        <button type="submit" name="show">Toon tabel</button>
    </form>
    <br>
    <?php require_once __DIR__ . '/includes/showlist.php'; ?>
</body>
</html>