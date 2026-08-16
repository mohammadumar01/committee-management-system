<?php
include("db.php");

$id = $_POST['id'];

$query = "UPDATE committees 
          SET status = 1 
          WHERE id = $id";

mysqli_query($conn, $query);

echo "Restored";
?>
