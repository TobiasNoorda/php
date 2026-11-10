
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <div id="header">
        <nav aria-label="Controller-menu">
            <a href="?controller=home">Home</a>
            <a href="?controller=about">about</a>
            <a href="?controller=contact">Contact</a>

        </nav>
    </div >

    <div id="content">
        <?php
if (isset($_GET["controller"])) {
    echo $_GET["controller"] ; }
?>
    </div>

    <div id= "footer">
            footer
    </div>


</body>
</html>