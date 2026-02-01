<?php 
include "connect.php";


$sql = "SELECT id, magac, xafad FROM info";
$result = mysqli_query($iskuxidh, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Info Table</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        table {
            width: 50%;
            margin: 20px auto;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<table>
    <tr>
        <th>ID</th>
        <th>Magac</th>
        <th>Xafad</th>
    </tr>
    <?php 
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>" . $row["id"] . "</td>
                    <td>" . $row["magac"] . "</td>
                    <td>" . $row["xafad"] . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>wuu dhamadey</td></tr>";
    }

    
    mysqli_close($iskuxidh);
    ?>
</table>

</body>
</html>
