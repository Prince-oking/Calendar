<?php
$name = combine("Johnny ", "Johnny ", "Yes ");
echo $name;

function combine(...$name){
   $allNames = "";
   for($i=0; $i<count($name); $i++)
      $allNames.=$name[$i];
   return $allNames;
}
?>