<?php
session_start();

$server = "localhost";
$user = "root";
$pass = "";
$db = "uni1";

$con = mysqli_connect($server, $user, $pass, $db);

if(!$con){
    die("not connected Failed: " . mysqli_connect_error());
}

$farriin = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

 
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($con, $sql);

    if(mysqli_num_rows($result) == 1){

        $row = mysqli_fetch_assoc($result);

        if($password == $row["password"]){
            $_SESSION["username"] = $row["username"];
            header("Location: index.php");
            exit();
        } else {
            $farriin = "Password waa khalad";
        }

    } else {
        $farriin = "Username ma jiro";
    }
}
?>

<html>
<body>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" value="Login">
</form>

<p><?php echo $farriin; ?></p>
</body>
</html>
