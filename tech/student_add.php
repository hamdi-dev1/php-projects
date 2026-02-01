<?php
include "db.php";

if (isset($_POST['save'])) {
    mysqli_query($conn,
        "INSERT INTO student (name,email,course)
         VALUES ('$_POST[name]','$_POST[email]','$_POST[course]')"
    );
    header("Location: index.php");
}
?>

<form method="POST">
    <input name="name" placeholder="Name"><br>
    <input name="email" placeholder="Email"><br>
    <input name="course" placeholder="Course"><br>
    <button name="save">Save</button>
</form>
