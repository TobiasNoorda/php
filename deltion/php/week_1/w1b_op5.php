<?php
 if (isset($_POST['submit'])) {
    $tafel = $_POST["tafel"] ;
    echo $tafel ;

    $begin = $_POST["begin"] ;

    $eind = $_POST["eind"] ;
 }



?>

<html>

<form method="POST" action="">
    <label>
        Tafel getal
        <input type="number" name="tafel" step="any" required>
    </label> <br>

    <label>
        Begin getal
        <input type="number" name="begin" step="any" required>
    </label> <br>

    <label>
        Eind waarde
        <input type="number" name="eind" step="any" required>
    </label>

    <button type="submit" name="submit">Verstuur</button>
</form>

</body>
    </html>