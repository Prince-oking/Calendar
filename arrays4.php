<?php
$cars = array(
    "brand"=>"Ford", 
    "model"=>"Mustang", 
    "year"=>1964);

showDetails($cars);
 
function showDetails($cars){
   foreach($cars as $index=>$value){
    echo "$index: $value <br>";
   }
}

?>

