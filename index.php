<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Committee Management System - Login</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>

<!-- Header -->
<header>
    <div class="header-left">
        <div class="org-text">
            <div class="org-name-hi">
                Software Development Project
            </div>

            <div class="org-name-en">
                Committee Management System
            </div>
        </div>
    </div>
</header>

<h1 class="login-heading">COMMITTEE MANAGEMENT SYSTEM</h1>

<!-- Login Box -->
<main class="login-container">

    <h2>Login</h2>

    <form action="backend/login.php" method="POST">

        <label>Username:</label>
        <input type="text" name="username" id="username" required>

        <label>Password:</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Login</button>

    </form>

</main>

<footer>
    <div class="footer-content">

        <div class="footer-org">
            Committee Management Software<br>
            समिति प्रबंधन सॉफ्टवेयर
        </div>

        <div class="footer-meta">
            © 2026 All Rights Reserved<br>
            Designed & Developed by Mohammad Umar
        </div>

    </div>
</footer>

</body>
</html>