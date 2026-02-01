<?php
$servername = "localhost";
$username = "root";
$password = "";
$db = "info";


$iskuxidh = mysqli_connect($servername, $username, $password, $db);

if (!$iskuxidh) {
    die("Connection Failed: " . mysqli_connect_error());
} 
if (!isset($_GET['id'])) {
    die("ID lama helin!");
}

$id = intval($_GET['id']); // secure

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST['mg'];
    $tel = $_POST['tl'];

    $qoral = mysqli_prepare($iskuxidh,
        "UPDATE CS15 SET Name = ?, Tel = ? WHERE id = ?"
    );

    mysqli_stmt_bind_param($qoral, "ssi", $name, $tel, $id);
    mysqli_stmt_execute($qoral);

    echo "<h3 style='color:green;'>✔️ Waa la beddelay!</h3>";
    exit();
}


$k = mysqli_query($iskuxidh, "SELECT Name, Tel FROM CS15 WHERE id = $id");
$layn = mysqli_fetch_assoc($k);

if (!$layn) {
    die("Record-kan lama helin!");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Update CS15</title>
</head>
<body>

<h2>Update Student</h2>

<form method="POST" action="edit.php?id=<?php echo $id; ?>">

    Name: 
    <input type="text" name="mg" 
           value="<?php echo $layn['Name']; ?>" required>
    <br><br>

    Tel: 
    <input type="text" name="tl" 
           value="<?php echo $layn['Tel']; ?>" required>
    <br><br>

    <button type="submit">UPDATE</button>

</form>

</body>
</html>
