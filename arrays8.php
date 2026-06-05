<?php
$months = array("January", "February", "March", "April");
foreach ($months as &$month) {
  $month = "May";
}
displayValues($months);
unset($month);
echo "month val: $month";


function displayValues($months){
    foreach ($months as $month) {
    echo "$month <br>";
    }
}

?>