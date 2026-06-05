<?php

$a = myPair("Joy", "Micheal", "Mark", "Ultra","Lahat");
echo $a;

function myPair($female, ...$male) {
  $couple = "";
  for($i = 0; $i < count($male); $i++) {
    $couple.="Si $female ay para ky $male[$i].<br>";
  }
  return $couple;
}
?>