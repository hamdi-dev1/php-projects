<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<style>

.wrong {
    color: red;
    font-size: 16px;
}
.tooltip {
    position: relative;
    display: inline-block;
}

.tooltip .tooltiptext {
    visibility: hidden;
    width: 180px;
    background-color: black;
    color: #fff;
    text-align: center;
    border-radius: 20px;
    padding: 16px;
    position: absolute;
    z-index: 1;
    top: -5px;
    left: 105%;
}

.tooltip:hover .tooltiptext {
    visibility: visible;
}

.form-container {
    max-width: 600px;
    margin: 50px auto;
    padding: 30px;
    background-color: skyblue;
    border: 20px solid #3498db;
    border-radius: 20px;
    box-shadow: 0 20px 20px darkblue;
    font-family: Arial, sans-serif;
}
.form-container input[type="text"],
.form-container input[type="number"],
.form-container input[type="email"],
.form-container textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border-radius: 5px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

.form-container input[type="submit"] {
    background-color: blueviolet;
    color: black;
    padding: 20px 25px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-size: 16px;
}
.form-container input[type="submit"]:hover {
    background-color: whitesmoke;
}

.tooltip .tooltiptext {
    width: 200px;
}

</style>
</head>

<body>

<?php
// Error variables
$idwrong=$namewrong=$tellwrong=$mother_namewrong=$classwrong=$semesterwrong=$xaaswrong=$qoraalkhalad="";
$emailwrong=$facultywrong=$yearwrong=$uniwrong=$feewrong=$countrywrong="";

// Values
$id=$name=$tell=$mother_name=$class=$semester=$xaas=$qoraal=$email=$faculty=$year=$university=$fee=$country="";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    function test($info){
        return htmlspecialchars(stripslashes(trim($info)));
    }

    $id = empty($_POST['q']) ? $idwrong="Enter your ID" : test($_POST['q']);
    $name = empty($_POST['k']) ? $namewrong="Enter your Name" : test($_POST['k']);
    $email = empty($_POST['email']) ? $emailwrong="Enter Email" : test($_POST['email']);
    $tell = empty($_POST['cv']) ? $tellwrong="Enter your Tell" : test($_POST['cv']);
    $mother_name = empty($_POST['n']) ? $mother_namewrong="Enter mother name" : test($_POST['n']);
    $faculty = empty($_POST['faculty']) ? $facultywrong="Enter faculty" : test($_POST['faculty']);
    $year = empty($_POST['year']) ? $yearwrong="Enter year" : test($_POST['year']);
    $class = empty($_POST['g']) ? $classwrong="Enter class" : test($_POST['g']);
    $semester = empty($_POST['s']) ? $semesterwrong="Enter semester" : test($_POST['s']);
    $university = empty($_POST['university']) ? $uniwrong="Enter university" : test($_POST['university']);
    $fee = empty($_POST['fee']) ? $feewrong="Enter fee" : test($_POST['fee']);
    $country = empty($_POST['country']) ? $countrywrong="Enter your country" : test($_POST['country']);
    $xaas = empty($_POST['xaas']) ? $xaaswrong="Select marital status" : test($_POST['xaas']);
    $qoraal = empty($_POST['qoraal']) ? $qoraalkhalad="Please fill" : test($_POST['qoraal']);
}
?>

<h1 style="text-align:center;">Personal Information Form</h1>

<div class="form-container">
<form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">


<label>ID:</label>
<div class="tooltip">
    <input type="text" name="q" placeholder="Enter your ID">
    <span class="tooltiptext">Your student ID number</span>
</div>
<span class="wrong"> * <?php echo $idwrong; ?></span>
<br>

<label>Name:</label>
<div class="tooltip">
    <input type="text" name="k" placeholder="Enter your name">
    <span class="tooltiptext">Write your full name</span>
</div>
<span class="wrong"> * <?php echo $namewrong; ?></span>
<br>

<label>Email:</label>
<div class="tooltip">
    <input type="email" name="email" placeholder="Email address">
    <span class="tooltiptext">Example: user@gmail.com</span>
</div>
<span class="wrong"> * <?php echo $emailwrong; ?></span>
<br>
<label>Tell:</label>
<input type="text" name="cv" placeholder="Tell number">
<span class="wrong"> * <?php echo $tellwrong; ?></span>
<br>

<label>Mother Name:</label>
<input type="text" name="n" placeholder="Enter mother name">
<span class="wrong"> * <?php echo $mother_namewrong; ?></span>
<br>
<label>Faculty:</label>
<input type="text" name="faculty" placeholder="Enter faculty">
<span class="wrong"> * <?php echo $facultywrong; ?></span>
<br>
<label>Year:</label>
<input type="text" name="year" placeholder="1st, 2nd, 3rd...">
<span class="wrong"> * <?php echo $yearwrong; ?></span>
<br>
<label>Class:</label>
<input type="text" name="g" placeholder="Class">
<span class="wrong"> * <?php echo $classwrong; ?></span>
<br>
<label>Semester:</label>
<input type="text" name="s" placeholder="semester">
<span class="wrong"> * <?php echo $semesterwrong; ?></span>
<br>
<label>University:</label>
<input type="text" name="university" placeholder="University name">
<span class="wrong"> * <?php echo $uniwrong; ?></span>
<br>

<label>Fee:</label>
<input type="number" name="fee" placeholder="Enter fee amount">
<span class="wrong"> * <?php echo $feewrong; ?></span>
<br>
<label>Country (From):</label>
<input type="text" name="country" placeholder="Your country">
<span class="wrong"> * <?php echo $countrywrong; ?></span>
<br>

<!-- Sex -->
<label>Sex:</label>
<input type="checkbox" name="jinsi" value="Female"> Female
<input type="checkbox" name="jinsi" value="Male"> Male
<br>

<!-- Marital Status -->
<label>Marital Status:</label>
<input type="radio" name="xaas" value="married"> Married
<input type="radio" name="xaas" value="single"> Single
<span class="wrong"> * <?php echo $xaaswrong; ?></span>
<br>
<label>Faaloo Bixi:</label>
<textarea name="qoraal" cols="30" rows="4" placeholder="Write something"></textarea>
<span class="wrong"> * <?php echo $qoraalkhalad; ?></span>
<br>

<input type="submit" value="Submit">

</form>
</div>

<?php

echo "<h2>Submitted Data:</h2>";
echo $id . "<br>";
echo $name . "<br>";
echo $email . "<br>";
echo $tell . "<br>";
echo $mother_name . "<br>";
echo $faculty . "<br>";
echo $year . "<br>";
echo $class . "<br>";
echo $semester . "<br>";
echo $university . "<br>";
echo $fee . "<br>";
echo $country . "<br>";
echo $xaas . "<br>";
echo $qoraal . "<br>";
?>

</body>
</html>
