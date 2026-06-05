<?php
session_start();
$x = $_POST['x'];
$y = $_POST['y'];

$sum = $x + $y;
$_SESSION['sum'] = $sum;

//echo "the sum of x and y: $sum";


header('location: calculator.php');
?>
