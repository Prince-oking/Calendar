<?php
$months = array("January", "February", "March", "April");
echo "The length of array is: ". count($months). "<br>";
echo "element 1: ". $months[0]. "<br>";
echo "element 2: ". $months[1]. "<br>";
echo "element 3: ". $months[2]. "<br>";
echo "element 4: ". $months[3]. "<br>";

$months[1] = "Pebrero";
echo "new element 2: ". $months[1]. "<br>";


?>