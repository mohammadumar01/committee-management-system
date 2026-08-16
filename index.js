document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault();   // stops normal form submit

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    fetch("backend/login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "username=" + encodeURIComponent(username) +
              "&password=" + encodeURIComponent(password)
    })
    .then(response => response.text())
    .then(data => {

        data = data.trim();   // important

        if (data === "admin") {
            window.location.href = "admin-dashboard.php";
        }
        else if (data === "user") {
            window.location.href = "user-dashboard.php";
        }
        else {
            alert(data);
        }

    })
    .catch(error => {
        console.error("Error:", error);
        alert("Login failed.");
    });
});
