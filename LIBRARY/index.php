<?php
include "db.php";
include "heading.php";

echo "<h2>Library Books</h2>";

$sql = "SELECT * FROM books ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    // show why it failed
    echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
} else {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
            echo "<p>Author: " . htmlspecialchars($row['author']) . "</p>";
            echo "<p>" . htmlspecialchars($row['description']) . "</p><hr>";
        }
    } else {
        echo "<p>No books found.</p>";
    }
}
?>
