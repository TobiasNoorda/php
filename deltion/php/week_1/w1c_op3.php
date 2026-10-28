<?php
$names = ['tobias', 'Tiemo', 'lars'];
$render = '';
foreach ($names as $name) {
    $render .= '<li>' . htmlspecialchars($name) . '</li>';
}
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <label>meer namen <input type="tekst" name="naam" step="any" required></label>
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <button name = "add"> een naam toevoegen </button>
</head>
<body>
    <h2>names</h2><ul><?= $render ?></ul>
</body>
</html>