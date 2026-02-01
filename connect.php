<?php
$servername ='localhost';
$username ='root';
$password = '';
$isuxidh = msqli_connect($servername, $username, $password);
if(!$iskuxidh){
    die("waa khalad ".msqli_connect_error());
}else{
    echo "waa laisku xidhay";
}
