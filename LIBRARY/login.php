<?php
include("./db.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, email, password, role FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verify the hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['email']   = $row['email'];
            $_SESSION['role']    = $row['role'];

            // Redirect based on role
            if ($row['role'] === 'admin') {
                header("Location: dashboard.php");
            } else {
                header("Location: student/student_dashboard.php");
            }
            exit;
        } else {
            $error = "❌ Wrong email or password!";
        }
    } else {
        $error = "❌ Wrong email or password!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include("./heading.php"); ?>
<body>
    <h1 class="head">Login Page</h1>
    <div class="register">
        <form action="login.php" method="post">
            Email: <input type="email" name="email" required><br><br>
            Password: <input type="password" name="password" required><br><br>
            <button type="submit">Login</button>
        </form>

        <?php if (!empty($error)): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>
    </div>
</body>
</html>