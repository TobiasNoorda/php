<?php
include 'includes/msqlconect.php';
include 'includes/msqlverander.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="includes/main.css">
</head>

<body>
    <div id="main1">
    <form method="GET" action="">
        <input type="text" name="naam" id="text" placeholder="name">
        <br>
        <input type="number" name="sweetness" id="text" placeholder="sweetness">
        <br>
        <input type="text" name="kleur" id="text" placeholder="kleur">
        <br>
        </div>
        <button type="submit" name="submit"> add </button>
    </form>
    
    <form method="POST">
        <button type="submit" name="show">Toon tabel</button>
    </form>

</body>

</html>
<?php
include 'includes/showlist.php';
?>