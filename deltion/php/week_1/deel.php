<!doctype html>
<body>
    <head>
    <?php
        // 8 % 3
        //if niet deelbaar injecteer in html
        if(isset($_GET["getal"])) {
            $getal = $_GET["getal"];
            $deel = $_GET["deel"];

            if ( $deel == 0){
                echo "kan niet delen door 0";
            } else {
              //  echo $deel. "<hr>";
                if(($getal % $deel) > 0 ) {
                    echo "niet deelbaar " ;
                    echo $getal. " / " . $deel. " = " . $getal / $deel ;
                }
                else{
                    echo "wel deelbaar " ;
                    echo $getal. " / " . $deel. " = " . $getal / $deel ;
                }
            }
        }
       
    ?>
    <form method="GET">
    
        <label for="getal">getal</label>
        <input  id="getal" name="getal" type="number"> 
        
        <label for="deel">deelgetal</label >
        <input  id="deel" name="deel" type="number">
        
        <button type="submit">Versturen</button>
    </form>
    </head>
</body>

