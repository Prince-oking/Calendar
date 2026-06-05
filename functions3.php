<?php
$x = 5;
echo "value of x after calling function: ". addMe($x). "<br>";
echo "value of x in the main php: $x <br>";

function addMe(&$x){
   return ++$x;
}

?>