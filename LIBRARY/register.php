<?php
require_once("./db.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = "user"; // default role

    // Hash the password before storing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>✅ Registered successfully! <a href='login.php'>Login now</a></p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<?php include("./heading.php"); ?>
<body>
    <h1 class="head">Registration Page</h1>
    <div class="register">
        <form action="register.php" method="post">
            Name: <input type="text" name="name" required><br><br>
            Email: <input type="email" name="email" required><br><br>
            Password: <input type="password" name="password" required><br><br>
            <button type="submit">Sign Up</button>
        </form>
    </div>
</body>
</html>
