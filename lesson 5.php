<?php
/*
echo (pi());
echo "<br>";
echo (max(2,3,5,-1,100,));
echo "<br>";
echo (min(-1,-100,1));
echo "<br>";
echo (sqrt(49));
echo "<br>";
echo (abs(-100));
echo "<br>";
echo (round(9.777891));

*/

$a = 10;
$b = 3;

echo $a + $b;  
echo "<br>";
echo $a - $b;  
echo "<br>";
echo $a * $b;  
echo "<br>";
echo $a / $b;  
echo "<br>";
echo $a % $b;  
echo "<br>";
echo $a ** $b;


$x = 10; 
echo "<br>";  
$x += 5; 
echo"<br>";  
$x -= 3;   

echo $x;




$a = 10;
$b = "10";

var_dump($a == $b); 
echo "<br>";
var_dump($a === $b); 
echo "<br>";
var_dump($a != $b);
echo "<br>";   
var_dump($a <> $b); 
echo "<br>" ; 
var_dump($a > 5);
echo "<br>";    
var_dump($a < 5);

echo "<br>";


$x = 5;

echo ++$x; 
echo "<br>";

$x = 5;
echo $x++; 
echo "<br>";

$x = 5;
echo --$x; // 4
echo "<br>";

$x = 5;
echo $x--;

echo "<br>";

$age = 20;

if($age > 18 AND $age < 30){
    echo "AND: Da'da waa ku jirtaa range-ka"; 
}

echo "<br>";

if($age > 18 OR $age == 18){
    echo "OR: Shuruud mid waa run"; 
}

echo "<br>";

$online = false;
if(!$online){
    echo "NOT: User-ka offline buuyahay";
}


?>

