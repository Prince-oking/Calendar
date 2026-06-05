<?php
$months = array("January", "February", "March", "April","May");
showMonths($months);
array_push($months,"June");
echo " new display <br>";
showMonths($months);

function showMonths($months){
    $x = 0;
    foreach($months as $month){
        echo "months ".(++$x)." : $month <br>";
    }
}
?>

