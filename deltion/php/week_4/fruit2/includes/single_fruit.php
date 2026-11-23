<?php
require_once __DIR__ . '/msqlconect.php';
if (isset($_GET['id']) && ctype_digit((string) $_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $conn->prepare("SELECT id, naam, sweetness, kleur FROM fruit2 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row) {
        echo "ID: " . (int) $row['id'] . "<br>";
        echo "Naam: " . htmlspecialchars($row['naam']) . "<br>";
        echo "Sweetness: " . htmlspecialchars($row['sweetness']) . "<br>";
        echo "Kleur: " . htmlspecialchars($row['kleur']) . "<br>";
        echo " <a href='../a_op1.php'>Terug</a>";
    } else {
        echo "Fruit niet gevonden. ";
        echo "<a href='../a_op1.php'>Terug</a>";
    }
} else {
    echo "Ongeldig fruit-ID.";
}




?>