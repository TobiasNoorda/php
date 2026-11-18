<?php
require_once __DIR__ . '/msqlconect.php';
if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $sql = "SELECT * FROM fruit2 WHERE id = $id";
    $result = $conn->query($sql);

    if ($row = $result->fetch_assoc()) {

        echo "ID: " . $row['id'] . "<br>";
        echo "Naam: " . $row['naam'] . "<br>";
        echo "Sweetness: " . $row['sweetness'] . "<br>";
        echo "Kleur: " . $row['kleur'] . "<br>";
        echo " <a href='../a_op1.php'>Terug</a>";


    }
}




?>