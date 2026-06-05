<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="POST">
        <label for="">Enter x</label>
        <input type="text" name="x" id="x">
        <br>
        <label for="">Enter y</label>
        <input type="text" name="y" id="x">

        <input type="submit" value="Calculate">

        <p>
            <?php
            if(isset($_SESSION['sum']))  echo $_SESSION['sum'];

            ?>
        </p>
    </form>
    
</body>
</html>