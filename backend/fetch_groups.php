<?php
require "db.php";

$sql = "SELECT * FROM groups";
$result = $conn->query($sql);

$groups = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $groups[] = $row;
    }
}

echo json_encode($groups);

$conn->close();
?>