document.addEventListener("DOMContentLoaded", function () {

    // 🔐 Role protection (USER only)
    const role = localStorage.getItem("role");
    if (role !== "user") {
        alert("Unauthorized access");
        window.location.href = "index.php";
        return;
    }

    const index = localStorage.getItem("viewCommitteeIndex");
    const committees = JSON.parse(localStorage.getItem("committees") || "[]");

    // ❌ If no index found
    if (index === null || !committees[index]) {
        alert("Committee not found");
        window.location.href = "user-dashboard.php";
        return;
    }

    const committee = committees[index];

    // 🔹 Set committee title
    document.getElementById("committeeTitle").innerText =
        `${committee.fullName} (${committee.shortName})`;

    const tbody = document.getElementById("membersTableBody");
    tbody.innerHTML = "";

    // 🔹 Populate members table (SERIAL ORDER)
    committee.members.forEach((member, i) => {

        const row = document.createElement("tr");

        row.innerHTML = `
            <td>${i + 1}</td>
            <td>${member.employee}</td>
            <td>${member.designation}</td>
            <td>${member.role}</td>
        `;

        tbody.appendChild(row);
    });
});
