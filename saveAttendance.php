<?php
// Berbache Wafaa - ISIL1
require_once "db.php";

if (!isset($_POST["id"], $_POST["present"], $_POST["participated"])) {
    echo "Error saving attendance.";
    $conn->close();
    exit();
}

$id = (int) $_POST["id"];
$present = (int) $_POST["present"] ? 1 : 0;
$participated = (int) $_POST["participated"] ? 1 : 0;

// A student cannot participate if absent
if ($present === 0) {
    $participated = 0;
}

$query = "UPDATE students
          SET present = ?, participated = ?
          WHERE id = ?";

$stmt = $conn->prepare($query);

if ($stmt) {
    $stmt->bind_param("iii", $present, $participated, $id);

    if ($stmt->execute() && $stmt->affected_rows >= 0) {
        echo "Attendance saved successfully.";
    } else {
        echo "Error saving attendance.";
    }

    $stmt->close();
} else {
    echo "Error saving attendance.";
}

$conn->close();
?>
