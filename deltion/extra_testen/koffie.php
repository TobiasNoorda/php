<?php
$conn = mysqli_connect("localhost", "root", "", "koffie");

if (!$conn) {
    die("Kan geen verbinding maken met MySQL: " . mysqli_connect_error());
}

if (isset($_SERVER["REQUEST_METHOD"])
    && $_SERVER["REQUEST_METHOD"] === "POST") {
    $naam = trim($_POST["naam"] ?? "");
    $kopjes = filter_input(INPUT_POST, "kopjes", FILTER_VALIDATE_INT);

    if ($naam !== "" && $kopjes !== false && $kopjes >= 0) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO resultaten (naam, kopjes) VALUES (?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "si", $naam, $kopjes);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($kopjes === 0) {
            $bericht = "Het is 0 kopjes, een theeleut!";
        } elseif ($kopjes <= 3) {
            $bericht = "Je bent een rustige koffiedrinker.";
        } elseif ($kopjes <= 7) {
            $bericht = "Je hebt behoorlijk veel koffie gedronken!";
        } elseif ($kopjes <= 12) {
            $bericht = "Je bloed is bijna espresso!";
        } else {
            $bericht = "Je koffiezetapparaat belt een hulpverlener!";
        }
    } else {
        $bericht = "Vul een naam en een geldig aantal kopjes in.";
    }
}

$resultaten = mysqli_query(
    $conn, "SELECT naam, kopjes FROM resultaten ORDER BY id DESC LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koffieverslavingstest</title>
</head>
<body>
    <h1>Koffieverslavingstest</h1>

    <form method="POST">
        <label for="naam">Naam:</label>
        <input type="text" id="naam" name="naam" required>

        <label for="kopjes">Aantal kopjes:</label>
        <input type="number" id="kopjes" name="kopjes" min="0" required>

        <button type="submit">Test mijn koffiegebruik</button>
    </form>

    <?php if (isset($bericht)): ?>
        <p>Hoi <?= htmlspecialchars($naam, ENT_QUOTES, "UTF-8") ?>! <?= htmlspecialchars($bericht, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <h2>Laatste 5 deelnemers</h2>
    <table>
        <tr>
            <th>Naam</th>
            <th>Kopjes</th>
        </tr>

        <?php while ($rij = mysqli_fetch_assoc($resultaten)): ?>
            <tr>
                <td><?= htmlspecialchars($rij["naam"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($rij["kopjes"], ENT_QUOTES, "UTF-8") ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>