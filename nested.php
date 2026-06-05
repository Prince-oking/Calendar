<?php
$age = 21;

if($age>17 && $age<100){
    echo "You are eligible to vote!<br>";
    if($age>59) 
        echo "You are senior citizen<br>"; //false
    elseif($age<60 || $age>29) 
        echo "You are getting older<br>";
    elseif($age<30) 
        echo "You are new voter<br>";
    else 
        echo "just vote!";

}
?>