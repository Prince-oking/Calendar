<?php
callMe();
sum();
sum(1,2);
function callMe($name = "Enter your name"){
    echo "Hello, It's me $name <br>"; 
}
function sum($x=0, $y=0){
    $sum = $x+$y;
    echo "sum: $sum <br> ";
}

?>