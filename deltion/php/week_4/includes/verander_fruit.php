<?php
require_once __DIR__ . '/msqlconect.php';
if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $sql = "SELECT * FROM fruit2 WHERE id = $id";
    $result = $conn->query($sql);

    if ($row = $result->fetch_assoc()) {

        echo "ID: " . $row['id'] . " <input type='number' name='id_verander' placeholder='ID' > <br>";
        echo "Naam: " . $row['naam'] . "<br>";
        echo "Sweetness: " . $row['sweetness'] . "<br>";
        echo "Kleur: " . $row['kleur'] . "<br>";
        

    }
}
if (isset($_POST['delete'])) {

    $id = $_POST['delete_fruit'];

    $sql = "DELETE FROM fruit2 WHERE id = $id";

    if ($conn->query($sql)) {
        echo "Fruit verwijderd!";
    } else {
        echo "Fout bij verwijderen: " . $conn->error;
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
    <form method="POST" action="../a_op1.php">
        <input type="hidden" name="delete_fruit" value="<?php echo $row['id']; ?>">
        <button type="submit" name="delete">Verwijder fruit</button>
        <a href="../a_op1.php">Terug</a>
    </form>
</body>
</html>
