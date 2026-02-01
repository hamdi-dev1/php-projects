<?php
$tiro = 123;
echo (is_int($tiro));
echo "<br>";
$tiro1 = 123.4;
echo (is_float($tiro1));
$magac ="ham";
echo (is_string($magac));
$y = 1.47e54;
var_dump($y);
$u = asin(9);
echo "<br>";
echo var_dump($u);
echo "<br>";
$r = "hami";

if (is_numeric($r)) {
    $result = 4555.44 + $r;
    echo $result;
} else {
    echo "String is not numeric!";
}
$salaan = "seetahay";
echo (is_numeric($salaan));
echo "<br>";
$number = 45.80;
$int_cast = (int)$number;
echo $int_cast;
echo "<br>";
$fee = "123";
$int_cast = (int)$fee;
echo $int_cast;



?>