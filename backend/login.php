<?php
session_start();
include("db.php");

$username = $_POST["username"];
$password = $_POST["password"];



$admin_query = "SELECT * FROM id_admin 
                WHERE username = '$username' 
                AND is_deleted = 'no'";

$admin_result = mysqli_query($conn, $admin_query);

if(mysqli_num_rows($admin_result) == 1){

    $row = mysqli_fetch_assoc($admin_result);

    if($row["password"] == md5($password)){

        $_SESSION["user_id"] = $row["id"];
        $_SESSION["username"] = $row["username"];   
        $_SESSION["role"] = "admin";

        header("Location: ../admin-dashboard.php");
        exit();
    }
}


$user_query = "SELECT * FROM id_users 
               WHERE username = '$username' 
               AND is_deleted = 'no'";

$user_result = mysqli_query($conn, $user_query);

if(mysqli_num_rows($user_result) == 1){

    $row = mysqli_fetch_assoc($user_result);

    if($row["password"] == md5($password)){

        $_SESSION["user_id"] = $row["id"];
        $_SESSION["username"] = $row["username"];   
        $_SESSION["role"] = "user";

        header("Location: ../user-dashboard.php");
        exit();
    }
}

echo "Invalid Username or Password";
?>