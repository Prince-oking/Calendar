<?php

$myArr = array(
  "brand"=>"Volvo", 
  "rank"=>15,
  "func"=>myFunction());

echo "brand:".$myArr["brand"]. "<br>";
echo "rank:".$myArr["rank"]. "<br>";
$myArr["func"];
 

function myFunction() {
  echo "I come from a function!<br>";
}
?>


