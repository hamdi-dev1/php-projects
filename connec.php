<?php 

$uservname="localhost";
$username="root";
$password= "";
$database = 'fasal';
$iskuxidh=mysqli_connect($uservname,$username,$password,$database);
if(!$iskuxidh){

    die("waa khalad".mysqli_connect_error());
} 
/*
$same = "CREATE DATABASE Fasal";
if(mysqli_query($iskuxidh,$same)){
    echo"walaysku xidhay";
}else{
    echo ("lama samyn".mysqli_error($iskuxidh));
}
*/

$samee = "CREATE TABLE CS15(
id int(3) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
magac VARCHAR(12) NOT NULL,
tel VARCHAR(10) NOT NULL,
reg_date TIMESTAP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)";
if (mysqli_query($iskuxidh, $samee)) {
    echo "waa la sameeyay table kii";

}else {
    echo ("lama samayn ".  mysqli_error($iskuxidh));
}

$same


mysqli_close($iskuxidh)
?>