<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>

<h2>Secure Form</h2>

<form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION['csrf_token']); ?>">

    fullname: <input type="text" name="fullname"><br><br>
    Age: <input type="number" name="age"><br><br>
    University: <input type="text" name="university"><br><br>
    Faculty: <input type="text" name="faculty"><br><br>
    Student ID: <input type="text" name="id"><br><br>
    Email: <input type="text" name="email"><br><br>
    Country: <input type="text" name="country"><br><br>

    <input type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("<h3 style='color:red;'>Invalid CSRF Token</h3>");
    }

    echo "<h3>Submitted Information (Secure Output)</h3>";

    echo "Full Name: " . h($_POST['fullname']) . "<br>";
    echo "University: " . h($_POST['university']) . "<br>";
    echo "Student ID: " . h($_POST['id']) . "<br>";
    echo "Email: " . h($_POST['email']) . "<br>";
    echo "Faculty: " . h($_POST['faculty']) . "<br>";
    echo "Age: " . h($_POST['age']) . "<br>";
    echo "Country: " . h($_POST['country']) . "<br>";
}
?>

