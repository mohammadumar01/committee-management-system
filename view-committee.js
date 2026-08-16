document.addEventListener("DOMContentLoaded", function () {

    const committees = JSON.parse(localStorage.getItem("committees") || "[]");
    const index = localStorage.getItem("viewCommitteeIndex");

    if (index === null || !committees[index]) {
        alert("No committee data found");
        window.location.href = "admin-dashboard.html";
        return;
    }

    const committee = committees[index];

    // Fill basic info
    document.getElementById("fullName").textContent = committee.fullName;
    document.getElementById("shortName").textContent = committee.shortName;

    // Fill member table
    const tbody = document.getElementById("memberTableBody");
    tbody.innerHTML = "";

    committee.members.forEach(member => {
        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${member.group}</td>
            <td>${member.employee}</td>
            <td>${member.designation}</td>
            <td>${member.role}</td>
        `;
        tbody.appendChild(row);
    });
});

// Back button
function goBack() {
    window.location.href = "admin-dashboard.html";
}
