<?php 
$servername = "localhost";
$username = "root";
$password = "";    
$db = "tech";  


$iskuxidh = mysqli_connect($servername, $username, $password, $db);

if (!$iskuxidh){
    die("Connection failed: " . mysqli_connect_error());
    
echo "Success: Database connected";
}
?>