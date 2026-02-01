<?php
include "connect.php";
if(isset($_POST['add_student'])){
    $fullname   = $_POST['fullname'];
    $attendance = $_POST['attendance'];
    $class      = $_POST['class'];
    $subject    = $_POST['subject'];
    $time       = $_POST['time'];
    $tell       = $_POST['tell'];

    $sql = "INSERT INTO students (fullname, attendance, class, subject, time, tell)
            VALUES ('$fullname', '$attendance', '$class', '$subject', '$time', '$tell')";
    mysqli_query($connect, $sql);
}


if(isset($_POST['add_course'])){
    $fullname   = $_POST['fullname_course'];
    $attendance = $_POST['attendance_course'];
    $class      = $_POST['class_course'];
    $subject    = $_POST['subject_course'];
    $time       = $_POST['time_course'];
    $tell       = $_POST['tell_course'];

    $sql = "INSERT INTO courses (fullname, attendance, class, subject, time, tell)
            VALUES ('$fullname', '$attendance', '$class', '$subject', '$time', '$tell')";
    mysqli_query($connect, $sql);
}

$students_result = mysqli_query($connect, "SELECT * FROM students");

$courses_result = mysqli_query($connect, "SELECT * FROM courses");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>School Management</title>
<style>
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: blue;
    padding: 20px;
}
h2 {text-align:center; color:black;}
.container {width: 50%; margin:auto; margin-bottom:30px;}
form {background:red; padding: 30px;px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.1);}
input, select {padding:10px; margin:5px 0; width:100%;}
button {padding:10px 20px; background:#0066ff; color:brown; border:none; border-radius:5px; cursor:pointer;}
button:hover {background:blue;}
.table-container {background:white; padding:20px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.1); margin-top:20px;}
table {width:100%; border-collapse:collapse;}
th, td {padding:12px; text-align:center; border-bottom:1px solid #ddd;}
th {background:#0066ff; color:white;}
tr:nth-child(even){background:#e6f0ff;}
tr:hover{background:#b0d42dff;}
.empty-row{text-align:center; padding:20px; font-weight:bold; color:#c10b99ff;}
</style>
</head>
<body>

<div class="container">
<h2>Add Student</h2>
<form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="text" name="attendance" placeholder="Attendance">
    <input type="text" name="class" placeholder="Class">
    <input type="text" name="subject" placeholder="Subject">
    <input type="text" name="time" placeholder="Time">
    <input type="text" name="tell" placeholder="Tell">
    <button type="submit" name="add_student">Add Student</button>
</form>
</div>

<div class="container">
<h2>Add Course</h2>
<form method="POST">
    <input type="text" name="fullname_course" placeholder="Full Name" required>
    <input type="text" name="attendance_course" placeholder="Attendance">
    <input type="text" name="class_course" placeholder="Class">
    <input type="text" name="subject_course" placeholder="Subject">
    <input type="text" name="time_course" placeholder="Time">
    <input type="text" name="tell_course" placeholder="Tell">
    <button type="submit" name="add_course">Add Course</button>
</form>
</div>


<div class="container table-container">
<h2>Students Table</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Attendance</th>
        <th>Class</th>
        <th>Subject</th>
        <th>Time</th>
        <th>Tell</th>
    </tr>
    <?php
    if(mysqli_num_rows($students_result) > 0){
        while ($row = mysqli_fetch_assoc($students_result)){
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['fullname']}</td>
                <td>{$row['attendance']}</td>
                <td>{$row['class']}</td>
                <td>{$row['subject']}</td>
                <td>{$row['time']}</td>
                <td>{$row['tell']}</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7' class='empty-row'>No data found</td></tr>";
    }
    ?>
</table>
</div>

<!-- Courses Table -->
<div class="container table-container">
<h2>Courses Table</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Attendance</th>
        <th>Class</th>
        <th>Subject</th>
        <th>Time</th>
        <th>Tell</th>
    </tr>
    <?php
    if(mysqli_num_rows($courses_result) > 0){
        while ($row = mysqli_fetch_assoc($courses_result)){
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['fullname']}</td>
                <td>{$row['attendance']}</td>
                <td>{$row['class']}</td>
                <td>{$row['subject']}</td>
                <td>{$row['time']}</td>
                <td>{$row['tell']}</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7' class='empty-row'>No data found</td></tr>";
    }
    ?>
</table>
</div>

<?php mysqli_close($connect); ?>
</body>
</html>
