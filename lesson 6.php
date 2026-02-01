<?php
$number1 = 12;
$number2 = 300;
$calamad = '+';   

if($calamad == '+'){
    echo $number1 + $number2;
}
elseif($calamad == '*'){
    echo $number1 * $number2;
}
else{
    echo "iskasax";
}

echo "<br>";


echo "<h3>Arithmetic Operators (+ - * / %)</h3>";

$a = 20;
$b = 6;

echo "a + b = " . ($a + $b) . "<br>";
echo "a - b = " . ($a - $b) . "<br>";
echo "a * b = " . ($a * $b) . "<br>";
echo "a / b = " . ($a / $b) . "<br>";
echo "a % b = " . ($a % $b) . "<br><br>";


echo "<h3>Comparison Operators (== != > < >= <=)</h3>";

$x = 10;
$y = 15;

echo "x == y ? "; var_dump($x == $y); echo "<br>";
echo "x != y ? "; var_dump($x != $y); echo "<br>";
echo "x > y ? ";  var_dump($x > $y); echo "<br>";
echo "x < y ? ";  var_dump($x < $y); echo "<br>";
echo "x >= y ? "; var_dump($x >= $y); echo "<br>";
echo "x <= y ? "; var_dump($x <= $y); echo "<br><br>";


echo "<h3>Logical Operators (&&  ||  !)</h3>";

$age = 22;
$hasID = true;


echo "age > 18 AND hasID ? ";
var_dump($age > 18 && $hasID);


echo "<br>age > 18 OR hasID ? ";
var_dump($age > 18 || $hasID);


echo "<br>NOT(age > 18) ? ";
var_dump(!($age>18));


?>