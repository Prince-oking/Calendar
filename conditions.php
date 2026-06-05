<?php
$username = "";
$password = "a";
if($username == "admin" && $password == "qwerty")
    echo "Login Successful!";
else if($username == "admin" && $password<>"qwerty")
    echo "Incorrect password";
else if($username <> "admin" && $password=="qwerty")
    echo "Incorrect username";
else if($username == "" || $password=="")
    echo "Empty Fields";
else echo "Invalid Account!";
?>