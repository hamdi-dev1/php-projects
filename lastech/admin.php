<?php
session_start();
include "db.php";

if ($_SESSION['role'] != 'admin') {
    echo "Access denied";
    exit();
}
?>

<h2>Admin Dashboard</h2>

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
<ul>
    <li>Math Exam</li>
    <li>Physics Exam</li>
</ul>

<a href="logout.php">Logout</a>
