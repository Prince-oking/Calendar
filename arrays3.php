<?php
$car = array(
    "brand"=>"Ford", 
    "model"=>"Mustang", 
    "year"=>1964);

showDetails($car);
$car["model"] = "Fiesta";
$car["year"] = "2005";
echo "updates values <br>";
showDetails($car);

function showDetails($car){
    echo "brand: ". $car["brand"]. "<br>";
    echo "model: ". $car["model"]. "<br>";
    echo "year: ". $car["year"]. "<br>";
}

?>

