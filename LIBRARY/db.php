<?php

$conn =  mysqli_connect("localhost","root", "", "library");

if($conn){
    echo "database conneceted";
  
    
}                
else {
    echo "database not  conneceted";
}


?>