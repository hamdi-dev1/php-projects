<html>
  <head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<ul>
<li> <a href="index.php"  class="active"> Home </a> </li>
<li> <a href="index.php"> Register </a> </li>
<li> <a href="Logout.php"> Logout </a> </li>
</ul>
</body>

</html>


<?php include "db.php"; ?>
<h2>Create (Add New Record)</h2>
<form method="POST" action="insert.php">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    Age: <input type="number" name="age"><br><br>
    <button type="submit">Save</button>
</form>
<hr>
<h2>Read (All Records)</h2>
<?php
$result = mysqli_query($connect, "SELECT * FROM student");
echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th> Action</th>
      </tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['Name']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['Age']."</td>";
    echo "<td>
            <a href='edit.php?id=".$row['id']."'>Update</a> |
            <a href='delete.php?id=".$row['id']."'>Delete</a>
          </td>";
    echo "</tr>";
}
echo "</table>";
?>