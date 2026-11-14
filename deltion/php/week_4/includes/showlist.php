<?php

if (isset($_POST['show'])) {
    $sql = "select * from fruit2" ;
      $result = $conn->query($sql);

 while ($row = $result->fetch_assoc()) {
        echo "<div id='fruit-item'> <br>";
        echo  " id: ". $row['id'] . "<br>";
        echo " name: " . $row['naam'] . "<br>";
        echo " sweetness: " . $row['sweetness'] . "<br>";
        echo " kleur: " . $row['kleur'] . "<br> </div>";
        echo '----------------------------------------------------';
        
 }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>