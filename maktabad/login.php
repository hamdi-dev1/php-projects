<?php
include("db.php");
session_start();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $email=trim($_POST['email']);
    $password=trim($_POST['password']);

    $stmt=$conn->prepare("SELECT id,name,email,password,role FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result=$stmt->get_result();

    if($result && $result->num_rows==1){
        $row=$result->fetch_assoc();
        if(password_verify($password,$row['password'])){
            $_SESSION['user_id']=$row['id'];
            $_SESSION['name']=$row['name'];
            $_SESSION['role']=$row['role'];

            if($row['role']=="admin"){header("Location: admin/add_book.php");}
            else{header("Location: admin/add_book.php");} // student page optional
            exit;
        }else{$error="❌ Wrong email or password!";}
    }else{$error="❌ Wrong email or password!";}
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include("heading.php"); ?>
<body>
<h1 class="head">Maktabadda Hamdi - Login</h1>
<div class="register">
<div class="container">
<form action="login.php" method="post">
Email: <input type="email" name="email" required><br><br>
Password: <input type="password" name="password" required><br><br>
<button type="submit">Login</button>
</form>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
</div>
</div>
</body>
</html>
