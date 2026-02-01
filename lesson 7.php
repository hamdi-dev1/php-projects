<?php

echo "<h2>1. FOR LOOP</h2>";

for($i = 1; $i <= 5; $i++){
    echo "For Loop Number: $i <br>";
}



echo "<hr><h2>2. WHILE LOOP</h2>";

$x = 1;

while($x <= 5){
    echo "While Loop Value: $x <br>";
    $x++;
}



echo "<hr><h2>3. DO...WHILE LOOP</h2>";

$y = 1;

do{
    echo "Do-While Value: $y <br>";
    $y++;
}
while($y <= 5);



echo "<hr><h2>4. FOREACH LOOP (Simple Array)</h2>";

$fruits = ["Apple", "Banana", "Mango"];

foreach($fruits as $fruit){
    echo "Fruit: $fruit <br>";
}



echo "<hr><h2>5. FOREACH (Key & Value)</h2>";

$students = [
    "Ali" => 18,
    "Hamdi" => 35,
    "Amina" => 21,
];

foreach($students as $name => $age){
    echo "$name age is $age<br>";
}

?>