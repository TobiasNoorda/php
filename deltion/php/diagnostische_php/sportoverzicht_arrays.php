<?php
if (isset($_GET['submit'])) {
    $niewtag = $_GET['niew'];
    $sporten = ["voetbal", "volleybal", "basketbal", "dansen", "hockey", $niewtag ];
   

    foreach ($sporten as $sport) {
        echo "<li>$sport</li>";

        if ($sport === "voetbal") {
            echo "dit is een populaire sport <br>";
        } else {
            echo "ook een leuke sport <br>";
        }
    }

}




?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>sport overzicht</h2>
    <form method="GET">
        <input type="text" required name="niew">
        <button type="submit" name="submit"> voeg toe </button>
    </form>
    <br><br>
     <form method="GET" action="resultaten.php">
        <input type="text" required name="sport">
        <input type="submit" name="submit"> zoek sport 
    </form>
</body>
</html>