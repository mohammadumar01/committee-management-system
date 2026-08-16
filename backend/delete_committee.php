<?php
include("db.php");

if(isset($_POST['id'])) {
    $id = intval($_POST['id']);
} else {
    echo "ERROR: ID not received";
    exit;
}

// ✅ delete + time save
$query = "UPDATE committees 
          SET status = 0, deleted_on = NOW() 
          WHERE id = $id";

if(mysqli_query($conn, $query)){
    echo "success";
} else {
    echo "error: " . mysqli_error($conn);
}
?>

//ek baar fir se kr rha hu yaad rakhna kitni baar kr diye ho 