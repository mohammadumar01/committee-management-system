$(document).on("change", ".groupSelect", function() {
    var group_id = $(this).val();
    var employeeDropdown = $(this).closest(".memberRow").find(".employeeSelect");

    $.ajax({
        url: "backend/fetch_employees.php",
        type: "POST",
        data: { group_id: group_id },
        success: function(response) {
            employeeDropdown.html(response);
        }
    });
});


$("#addMore").click(function() {

    var newRow = $(".memberRow:first").clone();

    newRow.find("select").val("");
    newRow.appendTo("#membersContainer");

});


$("#committeeForm").submit(function(e) {
    e.preventDefault();

    $.ajax({
        url: "backend/add_committee.php",
        type: "POST",
        data: $(this).serialize(),
        success: function(response) {
            alert(response);
            location.reload();
        }
    });
});

