<?php
$games = ['Minecraft', 'Tetris', 'Rocket League'];
$render = '';
foreach ($games as $game) {
    $render .= '<li>' . htmlspecialchars($game) . '</li>';
}
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arrays en foreach</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Games</h2><ul><?= $render ?></ul>
</body>
</html>