<?php
callMe("Abby");
callMe("Maria");
myDate("Cliff","26","Tagum City");
myDate("Corny Toe","18","Panabo City");


function callMe($name){
    echo "Hello, It's me $name <br>"; 
}
function myDate($name,$age,$location){
    echo "$name, $age years old, from $location <br>";
}
?>