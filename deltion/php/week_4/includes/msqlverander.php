<?php
if (isset($_POST['submit'])) {
    $naam = trim($_POST['naam'] ?? '');
    $sweetness = trim($_POST['sweetness'] ?? '');
    $kleur = trim($_POST['kleur'] ?? '');

    $stmt = $conn->prepare(
        "INSERT INTO fruit2 (naam, sweetness, kleur) VALUES (?, ?, ?)"
    );
    if (!$stmt) {
        die("Query preparation failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $naam, $sweetness, $kleur);

    if (!$stmt->execute()) {
        die("Insert failed: " . $stmt->error);
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>database1</title>
</head>

<body>
</body>

</html>