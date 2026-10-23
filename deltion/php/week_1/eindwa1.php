<?php
$render = "Vul een getal in.";
if (isset($_GET["getal"])) {
    $pie = pi() ;
   // echo $pie ;
    $getal = (float) $_GET["getal"];
    $render = "de omtrek: " . ($getal * $pie);
}
?>
<!doctype html>
<html lang="nl">
<head><meta charset="utf-8"><title>Invoer</title></head>
<body>
<form method="GET">
<label>diameter <input type="number" name="getal" step="any" required></label>
<button>Bereken</button>
</form>
<p><?= $render ?></p>
</body>
</html>
