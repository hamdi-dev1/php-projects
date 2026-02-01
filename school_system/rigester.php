<?php
session_start();
include "db.php";

$error = "";
$success = "";

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // ✅ Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        $error = "❌ Email already exists!";
    } else {
        // Haddii plain text password
        $sql = "INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$password','$role')";
        
        // Haddii password hash la isticmaalayo:
        // $hashed = password_hash($password, PASSWORD_DEFAULT);
        // $sql = "INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$hashed','$role')";

        if(mysqli_query($conn,$sql)){
            $success = "✅ User registered successfully! You can now login.";
        } else {
            $error = "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f0f4f8; font-family: Arial, sans-serif; }
.card { border-radius:15px; box-shadow:0 10px 20px rgba(0,0,0,0.2); }
input.form-control, select.form-control { border-radius:10px; }
.btn-primary { border-radius:10px; }
.alert { border-radius:10px; }
</style>
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4">
        <h4 class="text-center mb-4">Register User</h4>

        <?php if($error!=""){ ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php } ?>
        <?php if($success!=""){ ?>
            <div class="alert alert-success text-center"><?= $success ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <select name="role" class="form-control mb-3" required>
                <option value="">-- Select Role --</option>
                <option value="admin">Admin</option>
                <option value="teacher">Teacher</option>
                <option value="student">Student</option>
            </select>
            <button name="register" class="btn btn-primary w-100">Register</button>
        </form>

        <div class="mt-3 text-center">
            <a href="index.php">Go to Login</a>
        </div>

      </div>
    </div>
  </div>
</div>

</body>
</html>
