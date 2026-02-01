<?php
session_start();
include "db.php";

if ($_SESSION['role'] != 'admin') {
    echo "Access denied";
    exit();
}
?>

<h2>Admin Dashboard</h2>

<a href="register.php">Add User</a><br><br>

<h3>Teachers</h3>
<?php
$q = mysqli_query($conn, "SELECT name FROM users WHERE role='teacher'");
while ($row = mysqli_fetch_assoc($q)) {
    echo $row['name']."<br>";
}
?>

<h3>Students</h3>
<?php
$q = mysqli_query($conn, "SELECT name FROM users WHERE role='student'");
while ($row = mysqli_fetch_assoc($q)) {
    echo $row['name']."<br>";
}
?>

<h3>Exams</h3>
<?php
$q = mysqli_query($conn, "SELECT * FROM exams");
while ($row = mysqli_fetch_assoc($q)) {
    echo $row['exam_name']." - ".$row['exam_date']."<br>";
}
?>

<br>
<a href="logout.php">Logout</a>
