SEARCH CODE---------                                                                                     <html>
<head>
    <link rel="stylesheet" href="style.css">

    <?php include "menu.php"; ?>
</head>
<form action="" method="POST">
search <input type="text" name="raadi"> <br> <br>
<input type="Submit" value="Raadi">
</form>
</html>


<?php
include "db.php";

if (isset($_POST['raadi'])){
    $raadisuaal = $_POST['raadi'];
    $xidhiidh = mysqli_real_escape_string($conn, $raadisuaal);
    $sual = "SELECT * FROM People where id LIKE '%$raadisuaal%' OR magac LIKE '%$raadisuaal%' OR tel LIKE '%$raadisuaal%' OR xafad LIKE '%$raadisuaal%'";
    $result = mysqli_query($conn, $sual);

     if (mysqli_num_rows($result) > 0) {
            echo "<h3>NATIIJADA RAADINTA:</h3>";
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>magac</th><th>tel</th><th>xafad</th></tr>";

            // Loop through results and display them in a basic HTML table
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['tel'] . "</td>";
                echo "<td>" . $row['xafad'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p> xogtii lama hayo " . htmlspecialchars($raadisuaal) . "</p>";
        }


}


?>