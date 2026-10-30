
<?php
if (isset($_POST['bereken'])) {
    
    $aantal = $_POST['aantal'];
   if ($aantal > 10 || $aantal < 1) {
        echo "Het aantal moet tussen 1 en 10 liggen.";
    }
    else {
        $totaal = 10;
        $totaal = $totaal - $aantal;

        echo "Je gooit " . $aantal . " knikkers op.";
        echo " Er blijven " . $totaal . " knikkers over.";
      // for ($i = 0; $i < 100000000000; $i++) {
  //  echo "hoi";
//}
            
        }
    


}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Knikkers</title>
</head>
<body>

    <h1>Knikkers berekenen</h1>

    <form method="post" action="">
        <label>
            Hoeveel knikkers gooi je op?
            <input type="number" name="aantal" step="1" required>
        </label>

        <button type="submit" name="bereken">Bereken</button>
    </form>

</body>
</html>
