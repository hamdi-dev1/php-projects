<!DOCTYPE html>
<html>
<body>

<h2>Semester Form</h2>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">

    Name: 
    <input type="text" name="name" placeholder="Enter your full name">
    <span style="color:red;">*</span>
    <br><br>

    ID: 
    <input type="text" name="id" placeholder="Enter your student ID">
    <span style="color:red;">*</span>
    <br><br>

    Semester: 
    <input type="text" name="semester" placeholder="Enter your semester">
    <span style="color:red;">*</span>
    <br><br>

    Fee: 
    <input type="number" name="fee" placeholder="Enter fee amount">
    <span style="color:red;">*</span>
    <br><br>

    Year: 
    <input type="number" name="year" placeholder="Enter the year">
    <span style="color:red;">*</span>
    <br><br>

    <!-- Sex checkbox -->
    Sex:
    <input type="checkbox" name="sex[]" value="Male"> Male
    <input type="checkbox" name="sex[]" value="Female"> Female
    <br><br>

    <!-- Marital Status -->
    Marital Status:
    <input type="checkbox" name="status[]" value="Married"> Married
    <input type="checkbox" name="status[]" value="Single"> Single
    <br><br>

    Additional Notes:
    <br>
    <textarea name="notes" rows="5" cols="30" placeholder="Write any additional notes..."></textarea>
    <br><br>

    <input type="submit">

</form>

<?php
function hami($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = hami($_POST['name']);
    $id = hami($_POST['id']);
    $semester = hami($_POST['semester']);
    $fee = hami($_POST['fee']);
    $year = hami($_POST['year']);
    $notes = hami($_POST['notes']);

    // Checkbox values
    $sex = isset($_POST['sex']) ? implode(", ", $_POST['sex']) : "Not selected";
    $status = isset($_POST['status']) ? implode(", ", $_POST['status']) : "Not selected";

    echo "<h3>Submitted Information</h3>";
    echo "Name: $name<br><br>";
    echo "ID: $id<br><br>";
    echo "Semester: $semester<br><br>";
    echo "Fee: $fee<br><br>";
    echo "Year: $year<br><br>";
    echo "Sex: $sex<br><br>";
    echo "Marital Status: $status<br><br>";
    echo "Notes: $notes<br><br>";
}
?>
</body>
</html>
