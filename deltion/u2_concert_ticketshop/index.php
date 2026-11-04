<?php 
    include 'includes/header.php' ;

?>

    <h1>u kan hier je concert ticket bestellen</h1> <br><br>
    <form method="post" action="besteling.php" >
     <label >aantal tickets:</label><br>
    <input placeholder="aantal tickets" type="number"  min="1" max="8" name="aantal">
    <input type="submit" value="bestellen">



</form>

    



<br>
<?php 
    include 'includes/footer.php' ;

?>