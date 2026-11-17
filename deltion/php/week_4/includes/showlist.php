<?php

if (isset($_POST['show'])) {
  $sql = "select * from fruit2";
  $result = $conn->query($sql);
  echo "<br>";
  while ($row = $result->fetch_assoc()) {
    echo "<div id='fruit-item'> ";
    echo " id: " . $row['id'] . " / ";
    echo " name: " . $row['naam'] . " / ";
    echo " sweetness: " . $row['sweetness'] . " / ";
    echo " kleur: " . $row['kleur'] ;
    echo " <a href='includes/single_fruit.php?id=" . $row['id'] . "'>Bekijk fruit</a>";
     echo " <a href='includes/verander_fruit.php?id=" . $row['id'] . "'>verander fruit</a>";
    echo "<br> </div>";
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