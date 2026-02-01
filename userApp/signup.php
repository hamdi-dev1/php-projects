<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        die("❌ Email already registered. <a href='signup.html'>Go back</a>");
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, password_hash) VALUES ('$full_name','$email','$password_hash')";

    if (mysqli_query($conn, $sql)) {
        echo "✅ Signup successful! <a href='login.html'>Login here</a>";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }
}
?>
