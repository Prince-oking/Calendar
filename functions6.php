<?php

$a = myFamily("Doe", "Jane", "John", "Joey","Mark", "Mary");
echo $a;

function myFamily($lastName, ...$firstName) {
  $fullName = "";
  for($i = 0; $i < count($firstName); $i++) {
    $fullName.="Hi, $firstName[$i] $lastName.<br>";
  }
  return $fullName;
}
?>