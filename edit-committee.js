document.addEventListener("DOMContentLoaded", function () {

    /* ===== STATIC DATA ===== */
    const groups = {
        "Group A": ["Alice", "Bob", "Charlie"],
        "Group B": ["David", "Eva", "Frank"],
        "Group C": ["George", "Hannah", "Ian"]
    };

    const designations = [
        "Senior Engineer",
        "Junior Engineer",
        "Manager",
        "Director"
    ];

    const roles = [
        "Chairman",
        "Vice Chairman",
        "Member",
        "Expert",
        "QA Member",
        "User Rep",
        "MMC Rep"
    ];

    /* ===== FETCH DATA ===== */
    const committees =
        JSON.parse(localStorage.getItem("committees") || "[]");

    const editIndex =
        localStorage.getItem("editCommitteeIndex");

    if (editIndex === null || !committees[editIndex]) {
        alert("No committee selected for editing");
        window.location.href = "admin-dashboard.html";
        return;
    }

    const committee = committees[editIndex];

    /* ===== FILL COMMITTEE INFO ===== */
    document.getElementById("committeeFullName").value =
        committee.fullName;

    document.getElementById("committeeShortName").value =
        committee.shortName;

    const memberRows = document.getElementById("memberRows");
    memberRows.innerHTML = "";

    /* ===== FUNCTIONS ===== */
    function updateEmployeeDropdown(groupSelect, employeeSelect) {
        employeeSelect.innerHTML =
            `<option value="">Select Employee</option>`;

        if (groups[groupSelect.value]) {
            groups[groupSelect.value].forEach(emp => {
                employeeSelect.innerHTML +=
                    `<option value="${emp}">${emp}</option>`;
            });
        }
    }

    function createMemberRow(existing = null) {
        const row = document.createElement("div");
        row.className = "member-row";

        const group = document.createElement("select");
        group.innerHTML =
            `<option value="">Select Group</option>` +
            Object.keys(groups).map(g =>
                `<option value="${g}" ${
                    existing && existing.group === g ? "selected" : ""
                }>${g}</option>`
            ).join("");

        const employee = document.createElement("select");
        employee.innerHTML = `<option value="">Select Employee</option>`;

        if (existing) {
            updateEmployeeDropdown(group, employee);
            employee.value = existing.employee;
        }

        const designation = document.createElement("select");
        designation.innerHTML =
            `<option value="">Select Designation</option>` +
            designations.map(d =>
                `<option value="${d}" ${
                    existing && existing.designation === d ? "selected" : ""
                }>${d}</option>`
            ).join("");

        const role = document.createElement("select");
        role.innerHTML =
            `<option value="">Select Role</option>` +
            roles.map(r =>
                `<option value="${r}" ${
                    existing && existing.role === r ? "selected" : ""
                }>${r}</option>`
            ).join("");

        group.onchange = () =>
            updateEmployeeDropdown(group, employee);

        const removeBtn = document.createElement("button");
        removeBtn.type = "button";
        removeBtn.textContent = "−";
        removeBtn.onclick = () => row.remove();

        row.append(group, employee, designation, role, removeBtn);
        memberRows.appendChild(row);
    }

    /* ===== LOAD EXISTING MEMBERS ===== */
    committee.members.forEach(m => createMemberRow(m));

    document.getElementById("addRowBtn").onclick =
        () => createMemberRow();

    /* ===== UPDATE COMMITTEE ===== */
    document.getElementById("committeeForm").onsubmit = function (e) {
        e.preventDefault();

        const updatedMembers = [];

        document.querySelectorAll(".member-row").forEach(row => {
            const selects = row.querySelectorAll("select");
            const values = [...selects].map(s => s.value);

            if (values.every(v => v)) {
                updatedMembers.push({
                    group: values[0],
                    employee: values[1],
                    designation: values[2],
                    role: values[3]
                });
            }
        });

        committees[editIndex] = {
            ...committees[editIndex],
            fullName:
                document.getElementById("committeeFullName").value,
            shortName:
                document.getElementById("committeeShortName").value,
            members: updatedMembers
        };

        localStorage.setItem(
            "committees",
            JSON.stringify(committees)
        );

        localStorage.removeItem("editCommitteeIndex");

        window.location.href = "admin-dashboard.html";
    };

});
