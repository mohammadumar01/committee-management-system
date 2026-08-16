<?php
include("db.php");

$committee_id = intval($_POST['committee_id']);
$full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
$short_name = mysqli_real_escape_string($conn, $_POST['short_name']);

// ✅ Duplicate check (exclude current committee)
$check = mysqli_query($conn, 
"SELECT * FROM committees 
 WHERE (LOWER(full_name) = LOWER('$full_name') 
 OR LOWER(short_name) = LOWER('$short_name')) 
 AND id != $committee_id
 AND status = 1");

if(mysqli_num_rows($check) > 0){
    echo "Committee already exists!";
    exit();
}

// ✅ Update committee
mysqli_query($conn,
"UPDATE committees
 SET full_name='$full_name',
     short_name='$short_name'
 WHERE id=$committee_id");

// ✅ Delete old members
mysqli_query($conn,
"DELETE FROM committee_members
 WHERE committee_id=$committee_id");

// ✅ Insert new members
foreach($_POST['employee_id'] as $index => $emp_id) {

    $emp_id = intval($emp_id);
    $role = mysqli_real_escape_string($conn, $_POST['role'][$index]);

    mysqli_query($conn,
    "INSERT INTO committee_members
    (committee_id, employee_id, role)
    VALUES ($committee_id, $emp_id, '$role')");
}

// ✅ Success message
echo "Committee updated successfully!";
?>