<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>joeew</h2>
    <p>

            <?php
            $sporten = ["voetbal", "volleybal", "basketbal", "dansen", "hockey"];
            $sp = $_GET["sport"];

            include "functies.php";

            if (bestaatsport($sp, $sporten)) {
                echo "goed gedaan het is een sport";
            } else {
                echo "liegenaar het is geen sport";
            }
            ?>

    </p>
</body>

</html>