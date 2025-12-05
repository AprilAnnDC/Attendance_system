<?php
include "../db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = isset($_POST['employee_id']) ? intval($_POST['employee_id']) : 0;
    if ($employee_id <= 0) {
        header("Location: timein.php?error=invalid");
        exit();
    }

    $date = date('Y-m-d');
    $time_in = date('Y-m-d H:i:s'); // store full DATETIME

    // Check if employee already timed in today
    $check = $conn->prepare("SELECT * FROM attendance WHERE employee_id = ? AND date_log = ?");
    $check->bind_param("is", $employee_id, $date);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        header("Location: timein.php?error=duplicate");
        exit();
    }

    // Insert new time-in
    $stmt = $conn->prepare("INSERT INTO attendance (employee_id, time_in, date_log) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $employee_id, $time_in, $date);

    if ($stmt->execute()) {
        header("Location: timein.php?success=1");
        exit();
    } else {
        header("Location: timein.php?error=db");
        exit();
    }

    $stmt->close();
    $check->close();
}
?>
