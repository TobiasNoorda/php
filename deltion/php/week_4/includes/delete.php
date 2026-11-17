<?php
include("msqlconect.php");
if (isset($_POST['delete'])) {
    $delete_fruit = $_POST['delete_fruit'];

    $sql = "DELETE FROM fruit2 WHERE id = '$delete_fruit'";

    if ($conn->query($sql)) {
        echo "Fruit verwijderd!";
    } else {
        echo "Fout: " . $conn->error;
    }
}


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
</body>

</html>