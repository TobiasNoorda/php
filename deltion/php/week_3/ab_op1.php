<?php 
if (isset($_POST['submit'])) {
    
$idee = $_POST['texst'];
echo str_rot13($idee);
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

    <form method="POST" action="">
        <input type="text" name="texst" id="texst" placeholder="cecar berekenen">
        <button type= "submit" name= "submit"> jo </button>



    </form>
    



</body>
</html>