<?php
$sumVal = mySum(1,2,3,4,5,10);
echo $sumVal;

function mySum(...$values){
   $sum = 0;
   for($x=0;$x<count($values);$x++)
      $sum+=$values[$x];
   return $sum;
}
?>