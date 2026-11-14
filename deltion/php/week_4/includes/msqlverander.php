<?php
include("msqlconect.php");
 if(isset($_POST['submit'])){
    $naam = $_POST['naam'];
    $sweetness = $_POST['sweetness'];
    $kleur = $_POST['kleur'];
 

 
$sql = "INSERT INTO `fruit2` (`id`, `naam`, `sweetness`, `kleur`) VALUES (NULL, '$naam', '$sweetness', '$kleur');";
mysql_query($sql);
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