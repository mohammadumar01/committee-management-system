<?php 
session_start(); 
 
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") { 
    header("Location: index.php"); 
    exit(); 
} 
?> 

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Committee Management System - Admin Dashboard</title>
<link rel="stylesheet" href="admin-style.css">
</head>

<body>

<header class="header">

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

        <a href="add-committee.php" class="menu-btn">
            Add Committee
        </a>

        <a href="deleted-committees.php" class="menu-btn">
            Deleted Committees
        </a>

    </div>


    <div class="menu-right">

        <span class="menu-btn">
            Welcome Admin
        </span>

        <a href="backend/logout.php" class="menu-btn logout-btn">
            Logout
        </a>

    </div>

</nav>


<div class="page-container">

<div class="content">

    <div class="dashboard-banner">
        ADMIN DASHBOARD
    </div>


    <div class="dashboard-header">

        <div class="center-title" style="font-size:22px; margin-top:10px;">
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


        <tbody id="committeeTableBody"></tbody>

    </table>

</div>

</div>


<script>

// LOAD DATA
document.addEventListener("DOMContentLoaded", function () {

    fetch("backend/fetch_committees.php")

    .then(res => res.json())

    .then(data => {

        const tableBody =
            document.getElementById("committeeTableBody");

        tableBody.innerHTML = "";


        if (data.length === 0) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="5">
                        No committees found
                    </td>
                </tr>`;

            return;
        }


        data.forEach((committee, index) => {

            const row =
                document.createElement("tr");


            row.innerHTML = `

                <td>${index + 1}</td>

                <td>${committee.full_name}</td>

                <td>${committee.short_name}</td>

                <td>${committee.is_created}</td>

                <td>

                    <a class="action-btn view-btn"
                       href="view-committee.php?id=${committee.id}">
                       View
                    </a>


                    <a class="action-btn edit-btn"
                       href="edit-committee.php?id=${committee.id}">
                       Edit
                    </a>


                    <button
                        class="action-btn delete-btn"
                        data-id="${committee.id}">
                        Delete
                    </button>

                </td>

            `;


            tableBody.appendChild(row);

        });

    });

});


// DELETE
document.addEventListener("click", function(e) {

    if (e.target.classList.contains("delete-btn")) {

        const id =
            e.target.getAttribute("data-id");


        if (!confirm(
            "Are you sure you want to delete committee?"
        )) return;


        fetch("backend/delete_committee.php", {

            method: "POST",

            headers: {
                "Content-Type":
                    "application/x-www-form-urlencoded"
            },

            body: "id=" + id

        })

        .then(res => res.text())

        .then(data => {

            if (data.includes("success")) {

                location.reload();

            } else {

                alert("Delete failed: " + data);

            }

        })

        .catch(err => {

            alert("Error: " + err);

        });

    }

});

</script>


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