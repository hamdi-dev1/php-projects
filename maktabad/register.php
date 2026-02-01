<?php
require_once("./db.php");
if($_SERVER['REQUEST_METHOD']=="POST"){
    $name=trim($_POST['name']);
    $email=trim($_POST['email']);
    $password=trim($_POST['password']);
    $role=$_POST['role'] ?? 'users';
    $hashed=password_hash($password,PASSWORD_DEFAULT);

    $stmt=$conn->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$name,$email,$hashed,$role);
    if($stmt->execute()){
        echo "✅ Registered successfully. <a href='login.php'>Login</a>";
    }else{echo "❌ Error: ".$stmt->error;}
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include("heading.php"); ?>
<body>
  <h1 class="head">Maktabadda Hamdi - Registration</h1>
  <div class="register">
    <div class="container">
      <form action="register.php" method="post">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="hidden" name="role" value="users">
        <button type="submit">Sign Up</button>
      </form>
    </div>
  </div>
</body>
</html>
