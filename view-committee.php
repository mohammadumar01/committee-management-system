<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
header("Location: index.php");
exit();
}

include("backend/db.php");

if (!isset($_GET['id'])) {
die("No Committee Selected");
}

$committee_id = intval($_GET['id']);

/* Fetch Committee */
$committee_query = mysqli_query($conn,
"SELECT * FROM committees WHERE id = $committee_id"
);

if (!$committee_query) {
die("Committee Query Failed: " . mysqli_error($conn));
}

$committee = mysqli_fetch_assoc($committee_query);

/* Fetch Members */
$members_query = mysqli_query($conn,
"SELECT
    e.first_name,
    e.middle_name,
    e.last_name,
    g.name AS group_name,
    d.name AS designation_name,
    cm.role
    FROM committee_members cm
    JOIN id_emp e ON cm.employee_id = e.id
    LEFT JOIN id_group g ON e.group_id = g.id
    LEFT JOIN id_desig d ON e.desig_id = d.id
    WHERE cm.committee_id = $committee_id"
);

if (!$members_query) {
die("Members Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>View Committee</title>

<link rel="stylesheet" href="admin-style.css">

</head>

<body>


<!-- HEADER -->

<header class="header">

<div class="header-left">

    <div class="org-text">

        <div class="org-name-en">
            Committee Management System
        </div>

    </div>

</div>

</header>


<!-- MAIN CONTENT -->

<div class="page-container">

<main class="content">

    <h2>
        Committee Details
    </h2>


    <div style="margin-top:20px;">

        <strong>Full Name:</strong>

        <?php echo $committee['full_name']; ?>

    </div>


    <div style="margin-top:10px;">

        <strong>Short Name:</strong>

        <?php echo $committee['short_name']; ?>

    </div>


    <h3 style="margin-top:30px;">
        Members
    </h3>


    <table id="committeeTable">

        <thead>

            <tr>

                <th>S.No.</th>

                <th>Member Name</th>

                <th>Group</th>

                <th>Designation</th>

                <th>Role</th>

            </tr>

        </thead>


        <tbody>

            <?php

            $count = 1;

            while($row = mysqli_fetch_assoc($members_query)) {

            ?>

                <tr>

                    <td>
                        <?php echo $count++; ?>
                    </td>


                    <td>

                        <?php

                        echo $row['first_name']." ".
                                $row['middle_name']." ".
                                $row['last_name'];

                        ?>

                    </td>


                    <td>
                        <?php echo $row['group_name']; ?>
                    </td>


                    <td>
                        <?php echo $row['designation_name']; ?>
                    </td>


                    <td>
                        <?php echo $row['role']; ?>
                    </td>

                </tr>

            <?php } ?>

        </tbody>

    </table>


    <br>


    <a href="admin-dashboard.php" class="menu-btn">
        Back to Dashboard
    </a>


</main>

</div>


<!-- FOOTER -->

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


</body>

</html><A></A>