<!DOCTYPE html>
<html>
<body>

<h2>Semester Form</h2>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">

    Name: <input type="text" name="name"><br><br>

    ID: <input type="text" name="id"><br><br>

    Semester: <input type="text" name="semester"><br><br>

    Fee: <input type="number" name="fee"><br><br>

    Year: <input type="number" name="year"><br><br>

    <input type="submit" value="Submit">

</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    echo "<h3>Submitted Information</h3>";

    echo "Name: " . $_POST['name'] . "<br><br>";
    echo "ID: " . $_POST['id'] . "<br><br>";
    echo "Semester: " . $_POST['semester'] . "<br><br>";
    echo "Fee: " . $_POST['fee'] . "<br><br>";
    echo "Year: " . $_POST['year'] . "<br><br>";
}
?>
</body>
</html>
