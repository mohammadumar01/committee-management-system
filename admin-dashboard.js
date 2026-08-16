document.addEventListener("DOMContentLoaded", function () {

    fetch("./backend/fetch_committees.php")
    .then(response => response.json())
    .then(data => {

        const tableBody = document.getElementById("committeeTableBody");

        if (!tableBody) {
            console.error("committeeTableBody not found");
            return;
        }

        tableBody.innerHTML = "";

        if (data.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" style="text-align:center;">
                        No committees found
                    </td>
                </tr>
            `;
            return;
        }

        data.forEach((committee, index) => {

            const row = document.createElement("tr");

            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${committee.full_name}</td>
                <td>${committee.short_name}</td>
                <td>${committee.is_created}</td>
                <td>

                    <a class="action-btn view-btn" href="view-committee.php?id=${committee.id}">View</a>

                    <a class="action-btn edit-btn" href="edit-committee.php?id=${committee.id}">Edit</a>

                    <!-- ✅ FIXED DELETE -->
                    <button class="action-btn delete-btn" data-id="${committee.id}">
                        Delete
                    </button>

                </td>
            `;

            tableBody.appendChild(row);
        });

    })
    .catch(error => {
        console.error("Error loading committees:", error);
    });

});


// ✅ FINAL DELETE (WORKS EVERYWHERE)
document.addEventListener("click", function(e) {

    if (e.target.classList.contains("delete-btn")) {

        const id = e.target.getAttribute("data-id");

        if (!confirm("Are you sure you want to delete this committee?")) return;

        fetch("./backend/delete_committee.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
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