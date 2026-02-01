<?php
session_start();
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT id, full_name, password_hash FROM users WHERE email='$email'");
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            header("Location: dashboard.php");
            exit;
        } else {
            echo "❌ Invalid password. <a href='login.html'>Go back</a>";
        }
    } else {
        echo "❌ No account found with this email. <a href='signup.html'>Signup here</a>";
    }
}
?>
