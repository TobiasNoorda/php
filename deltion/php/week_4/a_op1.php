<?php
include "includes/delete.php";
require_once __DIR__ . '/includes/msqlconect.php';
require_once __DIR__ . '/includes/msqlverander.php';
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
    <form method="POST" action="">
        <input type="text" required name="naam" id="text" placeholder="name">
        <br>
        <input type="number" required name="sweetness" id="text" placeholder="sweetness">
        <br>
        <input type="text" required name="kleur" id="text" placeholder="kleur">
        <br>
        </div>
        <button type="submit" name="submit"> add </button>
    </form>
   
    
    <form method="POST">
        <button type="submit" name="show">Toon tabel</button>
    </form>
     <form method="POST">
        <button type="submit" name="delete">delete</button>
                <br>
        <input type="number" name="delete_fruit" id="text" placeholder="id van fruit die je wilt verwijderen">
    </form>


</body>
</html>
<?php
include 'includes/showlist.php';
?>