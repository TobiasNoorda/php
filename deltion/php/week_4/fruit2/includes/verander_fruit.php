<?php
require_once __DIR__ . '/msqlconect.php';

$row = null;
$message = '';

if (isset($_GET['id']) && ctype_digit((string) $_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $conn->prepare("SELECT id, naam, sweetness, kleur FROM fruit2 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if (isset($_POST['delete'])) {
    $id = filter_input(INPUT_POST, 'delete_fruit', FILTER_VALIDATE_INT);

    if ($id !== false && $id !== null) {
        $stmt = $conn->prepare("DELETE FROM fruit2 WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $message = "Fruit verwijderd!";
            $row = null;
        } else {
            $message = "Fout bij verwijderen: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    } else {
        $message = "Ongeldig fruit-ID.";
    }
}

if (isset($_POST['verander'])) {
    $id = filter_input(INPUT_POST, 'fruit_id', FILTER_VALIDATE_INT);
    $sweetness = trim($_POST['sweetness_verander'] ?? '');
    $kleur = trim($_POST['kleur_verander'] ?? '');
    $naam = trim($_POST['naam_verander'] ?? '');

    if ($id !== false && $id !== null && $naam !== '' && $kleur !== '' && $sweetness !== '') {
        $stmt = $conn->prepare(
            "UPDATE fruit2 SET sweetness = ?, kleur = ?, naam = ? WHERE id = ?"
        );
        $stmt->bind_param("sssi", $sweetness, $kleur, $naam, $id);

        if ($stmt->execute()) {
            $message = "Fruit veranderd!";
            $row = [
                'id' => $id,
                'naam' => $naam,
                'sweetness' => $sweetness,
                'kleur' => $kleur,
            ];
        } else {
            $message = "Fout bij veranderen: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    } else {
        $message = "Vul alle velden in.";
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fruit wijzigen</title>
</head>
<body>
    <?php if ($message !== ''): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if ($row): ?>
        <p>ID: <?php echo (int) $row['id']; ?><br>
        Naam: <?php echo htmlspecialchars($row['naam']); ?><br>
        Sweetness: <?php echo htmlspecialchars($row['sweetness']); ?><br>
        Kleur: <?php echo htmlspecialchars($row['kleur']); ?></p>

        <form method="POST" action="">
            <input type="hidden" name="delete_fruit" value="<?php echo (int) $row['id']; ?>">
            <button type="submit" name="delete">Verwijder fruit</button>
        </form>

        <h2>Verander fruit</h2>
        <form method="POST" action="">
            <input type="hidden" name="fruit_id" value="<?php echo (int) $row['id']; ?>">
            <input type="number" name="sweetness_verander" placeholder="Sweetness"
                   value="<?php echo htmlspecialchars($row['sweetness']); ?>" required>
            <br>
            <input type="text" name="kleur_verander" placeholder="Kleur"
                   value="<?php echo htmlspecialchars($row['kleur']); ?>" required>
            <br>
            <input type="text" name="naam_verander" placeholder="Naam"
                   value="<?php echo htmlspecialchars($row['naam']); ?>" required>
            <br>
            <button type="submit" name="verander">Verander fruit</button>
        </form>
    <?php else: ?>
        <p>Fruit niet gevonden.</p>
    <?php endif; ?>

    <a href="../a_op1.php">Terug</a>
</body>
</html>
