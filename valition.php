<html>
 <?php
 $magac = $tel = "";
 if ($_SERVER ["REQUEST_METHOD"]=="POST") {
 $magac = test ($_POST ["nn"]);
 $tel = test ($_POST ["tl"]);
 }
function test ($xog){
$xog = trim ($xog);
$xog = stripslashes ($xog);
$xog = htmlspecialchars ($xog); return $xog;
}?>

<form method = "POST"  action  = "<?php echo ($_SERVER
["PHP_SELF"]); ?>">

magac : <input type ="text" name ="nn"> <br>
tel : <input type ="text" name = "tl"> <br>
<input type ="submit">

<?php 
echo $magac;
echo "br";
echo $tel;
echo "br";
?>

</html>