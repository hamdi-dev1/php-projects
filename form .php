<html>
<body>

<form method="post" action="">
    magac: <input type="text" name="img">
    <br>
    <input type="submit">
</form>

<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hamdi = $_REQUEST['img'];
    if (empty($hamdi)) {
        echo "Fadlan buuxi";
    } else {
        echo "Magacaaga waa: " . $hamdi;
    }
}
?>

</body>
</html>
