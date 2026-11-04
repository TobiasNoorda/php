<?php 
    include 'includes/header.php' ;
    include 'includes/functies.php' ;
?>






<?php 
    $aantal= $_POST['aantal'];
   $totaal= getPrijs( $aantal);
   $kort= getkorting($aantal);

    echo     $aantal . " x 85" ;
    echo    "<br>". $kort ;
    echo    "<br>totaal: " . $totaal ;

?>
<?php 
    include 'includes/footer.php' ;

?>