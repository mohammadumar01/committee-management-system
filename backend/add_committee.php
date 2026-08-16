<?php
include("db.php");

$full_name = $_POST['full_name'];
$short_name = $_POST['short_name'];

$group_ids = $_POST['group_id'];
$employee_ids = $_POST['employee_id'];
$roles = $_POST['role'];

// 🔒 Secure input
$full_name = mysqli_real_escape_string($conn, $full_name);
$short_name = mysqli_real_escape_string($conn, $short_name);

// ✅ Duplicate check (full name + short name)
$check = mysqli_query($conn, 
"SELECT * FROM committees 
 WHERE (LOWER(full_name) = LOWER('$full_name') 
 OR LOWER(short_name) = LOWER('$short_name')) 
 AND status = 1");

if(mysqli_num_rows($check) > 0){
    echo "Committee already exists!";
    exit();
}

// ✅ Insert committee
mysqli_query($conn,
"INSERT INTO committees (full_name, short_name, status)
 VALUES ('$full_name', '$short_name', 1)");

$committee_id = mysqli_insert_id($conn);

// ✅ Insert members
for($i = 0; $i < count($employee_ids); $i++) {

    mysqli_query($conn,
    "INSERT INTO committee_members 
    (committee_id, employee_id, role)
    VALUES 
    ('$committee_id', '{$employee_ids[$i]}', '{$roles[$i]}')");
}

// ✅ Success message
echo "Committee and its members have been successfully created!";
?>