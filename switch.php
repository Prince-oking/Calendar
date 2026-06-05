<?php
$choice = "**";
switch($choice){
    case "+":
        echo "You selected addition";
        break;
    case "-":
        echo "You selected subtraction";
        break;
    case "*":
        echo "You selected multiplication";
        break;
    case "/":
        echo "You selected division";
        break;
    case "%":
        echo "You selected modulus";
        break;
    case "**":
        echo "You selected exponent";
        break;
    default:
        echo "Invalid operation!";
}
?>