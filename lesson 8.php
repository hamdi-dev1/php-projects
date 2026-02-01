<?php


function motherName(){
    return "Sacdiya";
}



function Birth($year){
    echo "Your birth year is: " . $year;
}



function Subtration($one, $two, $three){
    $result = $one - $two - $three;
    return $result;
}



function dateofbirth($day, $month, $year){
    echo "Date of birth: $day / $month / $year";
}



echo motherName(); 
echo "<br>";

Birth (1890); 
echo "<br>";

echo Subtration(100, 20, 10);  
echo "<br>";

dateofbirth (1, "feb", 1890); 
echo "<br>";

dateofbirth(1, "January", 1860); 

?>