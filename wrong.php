<html>
<head> 

<style>
    
  .wrong {color:red;}

</style>
</head>    

<?php

$idwrong=$namewrong=$tellwrong=$mother_namewrong=$classwrong=$semesterwrong=$xaaswrong=$qoraalkhalad="";
$id=$name=$tell=$mother_name=$class=$semester=$sex = $xaas = $qoraal="";
if($_SERVER["REQUEST_METHOD"] == "POST"){
     if(empty($_POST['q'])){
    $idwrong=" enter your id";
     }
else{
    $id=test($_POST["q"]);
}
     if(empty($_POST['k'])){
    $namewrong = " enter your name";
     }
else{
    $name=test($_POST["k"]);
}
     if(empty($_POST['cv'])){
    $tellwrong = " enter your tell";
     }
else{
   $tell=test($_POST["cv"]);
}
     if(empty($_POST['n'])){
    $mother_namewrong = " enter your mather_name";
     }
else{
    $mother_name=test($_POST["n"]);
}
     if(empty($_POST['g'])){
    $classwrong= " enter your class";
     }
else{
    $class=test($_POST["g"]);
}
     if(empty($_POST['s'])){
    $semesterwrong= " enter your semester";
     }
else{
    $semester=test($_POST["s"]);
}
if(empty($_POST['xaas'])){
    $xaaswrong = "Enter your marital status";
}else{
    $xaas=test($_POST['xaas']);
}
if(empty($_POST['qoraal'])){
    $qoraalkhalad =" Fadlan buuxi";
}else{
    $qoraal = test($_POST['qoraal']);
}


}
   



function test($info){
    $info=trim($info);
    $info=stripslashes($info);
    $info=htmlspecialchars($info);
    return $info;
}
?>

<h1>  personal information </h1>

<form method="POST" action="<?php echo ($_SERVER["PHP_SELF"]);?>">

ID:<input type="text" name="q" required placeholder="enter your id"> <span class="wrong"> * <?php  echo $idwrong;?> </span>
<br>

name:<input type="text" name="k" required placeholder="enter your name"> <span class="wrong"> * <?php  echo $namewrong;?> </span>
<br>

tell:<input type="text" name="cv"> <span class="wrong"> * <?php  echo $tellwrong;?> </span>
<br>

mather_name:<input type="text" name="n"> <span class="wrong"> * <?php  echo $mother_namewrong;?> </span>
<br>

class:<input type="text" name="g" placeholder="fasal gali"> <span class="wrong" > * <?php  echo $classwrong;?> </span>
<br>

semester:<input type="text" name="s"> <span class="wrong"> * <?php  echo $semesterwrong;?> </span>
<br>
Sex: <input type="Checkbox" name="jinsi" value="female"> Female
<input type="Checkbox" name="jinsi"  value="male"> Male
<span clas="wrong"> * <?php ?> </span>
<br>
Xaas:  <input type="Radio" name="xaas" value="marry"> Married
<input type="Radio" name="xaas" value="single"> Single
<span clas="wrong"> * <?php ?> </span>
<br>
Faaloo Bixi: <textarea name="qoraal" cols="30" rows="4" placeholder="Buxi" > </textarea>
<br>
<input type="Submit"> 
</form>


<?php

echo $id; 
echo  "<br>";
echo $name;
echo  "<br>";
echo $tell;
echo  "<br>";
echo $mother_name;
echo  "<br>";
echo $class;
echo  "<br>";
echo $semester;
echo  "<br>";
echo $xaas;
echo  "<br>";
echo $qoraal;
echo  "<br>";
?>

</html>