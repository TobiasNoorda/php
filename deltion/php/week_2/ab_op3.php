<?php
$names = ['tobias', 'Timothy van de hoek', 'lars'];
$render = '';


if (isset($_POST['add'])) {
    $naaat = $_POST['naam'];

    if (!empty($naaat)) {
        array_push($names, $naaat);
    }
}


foreach ($names as $name) {
   $render .= '<li>' . htmlspecialchars($name) . '</li>';
}
// array_push($naam ) 
?>
<!doctype html>
<html lang="nl">
<head>
    <form method = "post" action=" ">
    <meta charset="utf-8">
    <label>meer namen <input type="tekst" name= "naam" step="any" required></label>
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <button name = "add"> een naam toevoegen </button>
</form>
</head>
<body>
    <h2>names</h2><ul><?= $render ?></ul>
</body>
</html>