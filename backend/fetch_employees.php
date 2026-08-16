<?php
include 'db.php';

if (isset($_POST['group_id'])) {

    $group_id = $_POST['group_id'];

    $query = "SELECT id, first_name, last_name 
              FROM id_emp 
              WHERE group_id = '$group_id' 
              AND is_deleted = 'no'";

    $result = mysqli_query($conn, $query);

    echo '<option value="">Select Employee</option>';

    while ($row = mysqli_fetch_assoc($result)) {

        echo '<option value="'.$row['id'].'">'
            .$row['first_name'].' '.$row['last_name'].
        '</option>';
    }
}
?>