<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
</head>
<body>
    <form action="register.php" method="POST">
    <label for="name">Enter name:</label>
    <input type="text" name="name"> <br>
    <label for="email">Enter email address:</label>
    <input type="email" name="email"> <br>
    <label for="username">Enter username:</label>
    <input type="text" name="username"> <br>
    <label for="password">Enter password:</label>
    <input type="password" name="password"> <br>
    <label for="gender">Select gender:</label>
    <select name="gender">
        <option value="male">Male</option>
        <option value="female">Female</option>
    </select> <br>
    <label for="bdate">Enter birthdate:</label>
    <input type="date" name="bdate"> <br>
    <label for="name">Select civil status:</label>
     <select name="civilstatus">
        <option value="single">Single</option>
        <option value="married">Married</option>
    </select> <br>
    <input type="submit" value="REGISTER" name="register"> <br>
    </form>
    <?php 
        if(isset($_SESSION['error']) && $_SESSION['error']<>""){
            echo "<p> ".($_SESSION['error'])." </p> ";
        }

    ?>
</body>
</html>