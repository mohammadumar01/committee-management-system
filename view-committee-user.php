<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
header("Location: index.php");
exit();
}

include("backend/db.php");

if (!isset($_GET['id'])) {
die("No Committee Selected");
}

$committee_id = intval($_GET['id']);

/* ===============================
FETCH COMMITTEE
================================ */
$committee_query = mysqli_query(
$conn,
"SELECT * FROM committees WHERE id = $committee_id"
);

if (!$committee_query) {
die("Committee Query Failed: " . mysqli_error($conn));
}

$committee = mysqli_fetch_assoc($committee_query);


/* ===============================
FETCH MEMBERS
================================ */
$members_query = mysqli_query(
$conn,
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

<style>

    .committee-info {
        background: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .committee-info h2 {
        text-align: center;
        margin-top: 0;
        margin-bottom: 20px;
    }

    .committee-detail {
        margin: 10px 0;
        font-size: 16px;
    }

    .members-heading {
        margin-bottom: 12px;
    }

    .back-section {
        margin-top: 20px;
        text-align: center;
    }

</style>

</head>


<body>


<!-- ===== HEADER ===== -->

<header class="header">

<div class="header-left">

    <div class="org-text">

        <div class="org-name-en">
            Committee Management System
        </div>

    </div>

</div>

</header>


<!-- ===== MENU BAR ===== -->

<nav class="menu-bar">

<div class="menu-left">

    <a href="user-dashboard.php" class="menu-btn">
        Dashboard
    </a>

</div>


<div class="menu-right">

    <span class="menu-btn">
        Welcome User
    </span>

    <a href="backend/logout.php"
        class="menu-btn logout-btn">

        Logout

    </a>

</div>

</nav>


<!-- ===== MAIN CONTENT ===== -->

<div class="page-container">

<main class="content">


    <!-- Committee Information -->

    <div class="committee-info">

        <h2>
            Committee Details
        </h2>


        <div class="committee-detail">

            <strong>Full Name:</strong>

            <?php
            echo htmlspecialchars($committee['full_name']);
            ?>

        </div>


        <div class="committee-detail">

            <strong>Short Name:</strong>

            <?php
            echo htmlspecialchars($committee['short_name']);
            ?>

        </div>

    </div>


    <!-- Members -->

    <h3 class="members-heading">
        Committee Members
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

            while ($row = mysqli_fetch_assoc($members_query)) {

            ?>

                <tr>

                    <td>
                        <?php echo $count++; ?>
                    </td>


                    <td>

                        <?php

                        echo htmlspecialchars(
                            trim(
                                $row['first_name'] . " " .
                                $row['middle_name'] . " " .
                                $row['last_name']
                            )
                        );

                        ?>

                    </td>


                    <td>

                        <?php
                        echo htmlspecialchars($row['group_name']);
                        ?>

                    </td>


                    <td>

                        <?php
                        echo htmlspecialchars($row['designation_name']);
                        ?>

                    </td>


                    <td>

                        <?php
                        echo htmlspecialchars($row['role']);
                        ?>

                    </td>

                </tr>

            <?php

            }

            ?>

        </tbody>

    </table>


    <!-- Back Button -->

    <div class="back-section">

        <a href="user-dashboard.php"
            class="menu-btn">

            Back to Dashboard

        </a>

    </div>


</main>

</div>


<!-- ===== FOOTER ===== -->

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

</html>