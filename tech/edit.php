<?php
include "db.php";
$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM student WHERE id=$id")
);

if (isset($_POST['update'])) {
    mysqli_query($conn,
        "UPDATE student SET
        name='$_POST[name]',
        email='$_POST[email]',
        course='$_POST[course]'
        WHERE id=$id"
    );
    header("Location: index.php");
}
?>

<form method="POST">
    <input name="name" value="<?= $data['name']; ?>"><br>
    <input name="email" value="<?= $data['email']; ?>"><br>
    <input name="course" value="<?= $data['course']; ?>"><br>
    <button name="update">Update</button>
</form>
