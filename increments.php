<?php
$y=2;
$x = 1 - (--$y);
--$x;
$x+=2;
$x++;
$x = 2 + ($y++);

echo "value of x: $x <br>";
echo "value of y: $y";
?>