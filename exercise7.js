// Berbache Wafaa - ISIL1
$(document).ready(function() {
    $(".present, .participated").change(function() {
        var row = $(this).closest("tr");
        var id = row.data("id");
        var present = row.find(".present").is(":checked") ? 1 : 0;
        var participated = row.find(".participated").is(":checked") ? 1 : 0;

        // A student cannot participate if absent
        if (present == 0) {
            row.find(".participated").prop("checked", false);
            participated = 0;
        }

        $.ajax({
            type: "POST",
            url: "saveAttendance.php",
            data: {
                id: id,
                present: present,
                participated: participated
            },
            success: function(response) {
                $("#message").html(response);
            },
            error: function() {
                $("#message").html("Error saving attendance.");
            }
        });
    });
});
