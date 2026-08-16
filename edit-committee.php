<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}

include("backend/db.php");

if (!isset($_GET['id'])) {
    die("Invalid Committee ID");
}

$committee_id = intval($_GET['id']);

/* FETCH COMMITTEE DETAILS */
$committee_result = mysqli_query($conn,
"SELECT * FROM committees WHERE id = $committee_id");

$committee = mysqli_fetch_assoc($committee_result);

/* FETCH GROUPS */
$group_result = mysqli_query($conn,
"SELECT id, name FROM id_group WHERE is_deleted = 'no'");

$groups = [];

while($g = mysqli_fetch_assoc($group_result)){
$groups[] = $g;
}

/* FETCH EXISTING MEMBERS */

$members_result = mysqli_query($conn,
"SELECT cm.employee_id, cm.role, e.group_id
 FROM committee_members cm
 JOIN id_emp e ON cm.employee_id = e.id
 WHERE cm.committee_id = $committee_id");

if(mysqli_num_rows($members_result) == 0){
$members_result = mysqli_query($conn,
"SELECT '' as employee_id, '' as role, '' as group_id");
}

/* FETCH ALL EMPLOYEES */

$emp_result = mysqli_query($conn,
"SELECT id, first_name, middle_name, last_name
 FROM id_emp
 WHERE is_deleted='no'");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Edit Committee</title>

<link rel="stylesheet" href="admin-style.css">

</head>

<body>

<header>

<div class="header-left">

<div class="org-text">

<div class="org-name-en">
Committee Management System
</div>

</div>

</div>

</header>


<nav class="menu-bar">

<div class="menu-left">

<a href="admin-dashboard.php" class="menu-btn">Dashboard</a>

<a href="deleted-committees.php" class="menu-btn">Deleted Committees</a>

</div>

<div class="menu-right">

<a href="backend/logout.php" class="menu-btn logout-btn">Logout</a>

</div>

</nav>



<div class="page-container">

<main class="content">

<h2 style="text-align:center;">Edit Committee</h2>


<form id="committeeForm" style="max-width:800px;margin:auto;">

<input type="hidden" name="committee_id" value="<?php echo $committee_id; ?>">


<label>Committee Full Name:</label>

<input type="text" name="full_name"
value="<?php echo $committee['full_name']; ?>" required>


<label>Committee Short Name:</label>

<input type="text" name="short_name"
value="<?php echo $committee['short_name']; ?>" required>


<hr>


<div id="membersContainer">

<?php while($member = mysqli_fetch_assoc($members_result)) { ?>


<div class="memberRow">


<label>Group:</label>

<select name="group_id[]" class="groupSelect" required>

<option value="">Select Group</option>

<?php

foreach($groups as $group){

$selected = ($group['id'] == $member['group_id']) ? "selected" : "";

echo "<option value='".$group['id']."' $selected>".$group['name']."</option>";

}

?>

</select>



<label>Employee:</label>

<select name="employee_id[]" class="employeeSelect" required>

<option value="">Select Employee</option>

<?php

mysqli_data_seek($emp_result,0);

while($emp = mysqli_fetch_assoc($emp_result)) {

$selected = ($emp['id'] == $member['employee_id']) ? "selected" : "";

echo "<option value='".$emp['id']."' $selected>

".$emp['first_name']." ".$emp['middle_name']." ".$emp['last_name']."

</option>";

}

?>

</select>



<label>Role:</label>

<select name="role[]" required>

<option value="Chairman" <?= $member['role']=="Chairman"?"selected":""; ?>>Chairman</option>

<option value="Vice Chairman" <?= $member['role']=="Vice Chairman"?"selected":""; ?>>Vice Chairman</option>

<option value="Member Secretary" <?= $member['role']=="Member Secretary"?"selected":""; ?>>Member Secretary</option>

<option value="Member" <?= $member['role']=="Member"?"selected":""; ?>>Member</option>

</select>

<button type="button" class="removeMember"
style="background:red;color:white;margin-top:10px;">
Remove
</button>

<hr>

</div>

<?php } ?>

</div>



<div style="text-align:center;">

<button type="button" id="addMore"
style="margin:10px;padding:8px 15px;">

+ Add Another Member

</button>

</div>



<div style="text-align:center;">

<button type="submit"

style="background-color:blue;

color:white;

padding:10px 20px;

border:none;

border-radius:5px;

font-size:16px;">

Update Committee

</button>

</div>



</form>

</main>

</div>



<footer>

<div class="footer-content">

<div class="footer-org">

Committee Management Software<br>

समिति प्रबंधन सॉफ्टवेयर

</div>

<div class="footer-meta">

© 2026 All Rights Reserved<br>

Designed & Developed by QRS&IT

</div>

</div>

</footer>



<!-- jQuery LOCAL FILE -->
<script src="assets/jquery-3.6.0.min.js"></script>

<script>

// group change → employees load
$(document).on("change", ".groupSelect", function(){

var group_id = $(this).val();
var employeeDropdown = $(this).closest(".memberRow").find(".employeeSelect");

$.post("backend/fetch_employees.php",
{ group_id: group_id },
function(response){
employeeDropdown.html(response);
});

});


// remove member row
$(document).on("click",".removeMember",function(){

if($(".memberRow").length > 1){
$(this).closest(".memberRow").remove();
}else{
alert("At least one member required");
}

});

// add another member
$("#addMore").click(function(){

var newRow = $(".memberRow:first").clone();
newRow.find("select").val("");

$("#membersContainer").append(newRow);

});


// update committee
$("#committeeForm").submit(function(e){

e.preventDefault();

$.post("backend/update_committee.php",
$(this).serialize(),
function(response){

alert(response);
window.location.href="admin-dashboard.php";

});

});

</script>



</body>

</html>