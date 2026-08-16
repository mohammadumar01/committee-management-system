<?php
session_start();

if (!isset($_SESSION["user_id"]) || strtolower($_SESSION["role"]) !== "admin") {
    header("Location: index.php");
    exit();
}

include("backend/db.php");


$group_result = mysqli_query($conn,
"SELECT id, name FROM id_group WHERE is_deleted = 'no'");

if(!$group_result){
    die("Group Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Committee</title>
    <link rel="stylesheet" href="admin-style.css">

    <!-- jQuery -->
    <script src="assets/jquery-3.6.0.min.js"></script>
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

        <a href="admin-dashboard.php" class="menu-btn">
            Dashboard
        </a>

        <a href="deleted-committees.php" class="menu-btn">
            Deleted Committees
        </a>

    </div>

    <div class="menu-right">

        <a href="backend/logout.php" class="menu-btn logout-btn">
            Logout
        </a>

    </div>

</nav>


<div class="page-container">

    <main class="content">

        <h2 style="text-align:center;">
            Add Committee
        </h2>


        <form id="committeeForm"
              style="max-width:800px;margin:auto;">

            <label>Committee Full Name:</label>

            <input type="text"
                   name="full_name"
                   required>


            <label>Committee Short Name:</label>

            <input type="text"
                   name="short_name"
                   required>


            <hr>


            <div id="membersContainer">

                <div class="memberRow">

                    <label>Group:</label>

                    <select name="group_id[]"
                            class="groupSelect"
                            required>

                        <option value="">
                            Select Group
                        </option>

                        <?php while($row = mysqli_fetch_assoc($group_result)) { ?>

                        <option value="<?= $row['id']; ?>">

                            <?= $row['name']; ?>

                        </option>

                        <?php } ?>

                    </select>


                    <label>Employee:</label>

                    <select name="employee_id[]"
                            class="employeeSelect"
                            required>

                        <option value="">
                            Select Employee
                        </option>

                    </select>


                    <label>Role:</label>

                    <select name="role[]" required>

                        <option value="">
                            Select Role
                        </option>

                        <option value="Chairman">
                            Chairman
                        </option>

                        <option value="Vice Chairman">
                            Vice Chairman
                        </option>

                        <option value="Member Secretary">
                            Member Secretary
                        </option>

                        <option value="Member">
                            Member
                        </option>

                    </select>

                    <hr>

                </div>

            </div>


            <div style="text-align:center;">

                <button type="button"
                        id="addMore"
                        style="margin:10px;padding:8px 15px;">

                    + Add Another Member

                </button>

            </div>


            <div style="text-align:center;">

                <button type="submit"
                        style="background-color:green;
                               color:white;
                               padding:10px 20px;
                               border:none;
                               border-radius:5px;
                               font-size:16px;">

                    Add Committee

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

            Designed & Developed as a Full Stack Project

        </div>

    </div>

</footer>


<script>

$(document).on("change", ".groupSelect", function() {

    var group_id = $(this).val();

    var employeeDropdown =
        $(this).closest(".memberRow")
        .find(".employeeSelect");


    $.post("backend/fetch_employees.php",
    { group_id: group_id },

    function(response) {

        employeeDropdown.html(response);

    });

});


$("#addMore").click(function() {

    var newRow =
        $(".memberRow:first").clone();

    newRow.find("select").val("");

    $("#membersContainer").append(newRow);

});


$("#committeeForm").submit(function(e){

    e.preventDefault();


    $.post("backend/add_committee.php",
    $(this).serialize(),

    function(response){

        alert(response);

        window.location.href =
            "admin-dashboard.php";

    });

});

</script>


</body>
</html>