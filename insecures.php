<?php
// insecure_fullform.php
// DO NOT USE IN REAL PROJECTS – insecure example ONLY
?>
<!DOCTYPE html>
<html>
<head>
<title>Insecure Full Form</title>
</head>
<body>

<h2>Insecure Full Form (Unsafe)</h2>

<form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">

  Full Name: <input type="text" name="fullname"><br><br>
   Age: <input type="number" name="age"><br><br>
  University: <input type="text" name="university"><br><br>
  Faculty: <input type="text" name="faculty"><br><br>
  Student ID: <input type="text" name="id"><br><br>
  Email: <input type="text" name="email"><br><br>
  Country: <input type="text" name="country"><br><br>

  <input type="submit">

</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    echo "<h3>Submitted Information (Insecure Output)</h3>";
    echo "Full Name: " . $_POST['fullname'] . "<br>";
    echo "University: " . $_POST['university'] . "<br>";
    echo "Student ID: " . $_POST['id'] . "<br>";
    echo "Email: " . $_POST['email'] . "<br>";
    echo "Faculty: " . $_POST['faculty'] . "<br>";
    echo "Age: " . $_POST['age'] . "<br>";
    echo "Country: " . $_POST['country'] . "<br>";

    // ❌ SQL Injection Vulnerable Example:
    // $pdo = new PDO("mysql:host=localhost;dbname=test", "root", "");
    // $sql = "INSERT INTO students (fullname, university, studentid, email, faculty, age, country)
    //        VALUES ('".$_POST['fullname']."', '".$_POST['university']."', '".$_POST['id']."',
    //        '".$_POST['email']."', '".$_POST['faculty']."', '".$_POST['age']."', '".$_POST['country']."')";
    // $pdo->exec($sql); // ❌ VERY INSECURE
}
?>
</body>
</html>


