document.addEventListener("DOMContentLoaded", function () {

    fetch("backend/fetch_deleted_committees.php")
    .then(response => response.json())
    .then(data => {

        const tableBody = document.getElementById("deletedTableBody");
        tableBody.innerHTML = "";

        if (data.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" style="text-align:center;">
                        No deleted committees found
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
                <td>${committee.deleted_on || 'N/A'}</td> 
                <td>
                    <button onclick="restoreCommittee(${committee.id})">
                        Restore
                    </button>
                </td>
            `;

            tableBody.appendChild(row);
        });

    });

});

function restoreCommittee(id) {

    if (!confirm("Restore this committee?")) return;

    fetch("backend/restore_committee.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + id
    })
    .then(res => res.text())
    .then(() => location.reload());
}
