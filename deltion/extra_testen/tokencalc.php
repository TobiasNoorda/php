<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Token Calculator</title>
</head>

<body>
    <form method="post">

        <label for="text">aantal chests per game:</label>
        <input type="number" name="text" id="text" placeholder="aantal chests per game">
        <br>
        <label for="games">aantal games:</label>
        <input type="number" name="games" id="games" placeholder="aantal games">
        <br>
        <label for="checkbox">speel je sqads</label>

        <input type="checkbox" name="checkbox" id="checkbox">
        <button type="submit" name="submit">Submit</button>

    </form>

    <?php
    if (isset($_POST['submit'])) {

        $kans = 137500;
        $cpg = $_POST['text'];
        $games = $_POST['games'];
        $gemidelde_games = $cpg / $kans;
        $totaal_chests = $games * $cpg;
      
        echo "$cpg chests per game";
        echo "<br>Aantal games: $games";

        if (isset($_POST['checkbox'])) {
            $totaal_chests_squads = $totaal_chests * 4;
            $cpgkans = $totaal_chests_squads / $kans;
            $gemiddeldegames = $cpg / $kans * 4; ; 
                 
        echo "<br>Totaal chests met je squads geopend: $totaal_chests_squads";
        } else {
            $cpgkans = $totaal_chests / $kans;
            $gemiddeldegames = $cpg / $kans; 
           
        }
         echo "<br>Totaal chests zelf geopend: $totaal_chests";
        echo "<br>Kans dat je hem al hebt gekregen: " . ($cpgkans * 100) . "% ";
        echo "<br> kans per game $gemiddeldegames";
    }
    ?>
</body>

</html>