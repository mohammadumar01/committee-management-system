<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("db.php");

header('Content-Type: application/json');

$query = "SELECT * FROM committees 
          WHERE status = 1 
          ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);


