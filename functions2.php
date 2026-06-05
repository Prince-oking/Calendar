<?php
echo prepName("Toto", "Male") . "<br>";
echo prepName("Donna", "Female"). "<br>";
echo prepName("Mark", "Non-binary"). "<br>";

function prepName($name,$gender){
    $finalName = $name;
    if($gender=="Male") $finalName = "Mr. ". $name;
    if($gender=="Female") $finalName = "Ms. ". $name;
    return $finalName;
}
 

?>