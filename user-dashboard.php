<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
header("Location: index.php");
exit();
}

include("backend/db.php");

$query = "SELECT * FROM committees 
        WHERE status = 1 
        ORDER BY is_created DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
die("Query Failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link rel="stylesheet" href="admin-style.css">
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
<div class="menu-left"></div>

<div class="menu-right">
    <span class="menu-btn">Welcome <?php echo $_SESSION['username']; ?></span>
    <a href="backend/logout.php" class="menu-btn logout-btn">
        Logout
    </a>
</div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<div class="page-container">
<main class="content">

    <div class="dashboard-header">
        
        <div class="center-title">
            Committees 
        </div>
    </div>

    <table id="committeeTable">
        <thead>
            <tr>
                <th>S.No.</th>
                <th>Committee Full Name</th>
                <th>Short Name</th>
                <th>Created On</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $count = 1;
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $count++; ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['short_name']); ?></td>
                <td><?php echo htmlspecialchars($row['is_created']); ?></td>
                <td>
                    <a href="view-committee-user.php?id=<?php echo $row['id']; ?>" 
                        class="menu-btn">
                        View
                    </a>
                </td>
            </tr>
            <?php } ?>
        </tbody>

    </table>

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
        Designed & Developed by QRS&IT
    </div>
</div>
</footer>

</body>
</html>