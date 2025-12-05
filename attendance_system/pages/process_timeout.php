<?php
include "../db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = isset($_POST['employee_id']) ? intval($_POST['employee_id']) : 0;
    if ($employee_id <= 0) {
        header("Location: timeout.php?error=invalid");
        exit();
    }

    $date = date('Y-m-d');
    $time_out = date('Y-m-d H:i:s'); // full DATETIME

    // Check if employee timed in today and hasn't timed out yet
    $check = $conn->prepare("SELECT * FROM attendance WHERE employee_id = ? AND date_log = ? AND time_out IS NULL");
    $check->bind_param("is", $employee_id, $date);
    $check->execute();
    $check_result = $check->get_result();

    if($check_result->num_rows === 0){
        header("Location: timeout.php?error=notin");
        exit();
    }

    $log = $check_result->fetch_assoc();
    $time_in = $log['time_in'];

    // Calculate total minutes
    $total_minutes = floor((strtotime($time_out) - strtotime($time_in)) / 60);

    // Get rate per minute
    $rate_res = $conn->prepare("SELECT rate_per_minute FROM employees WHERE id = ?");
    $rate_res->bind_param("i", $employee_id);
    $rate_res->execute();
    $rate_result = $rate_res->get_result()->fetch_assoc();
    $rate_per_minute = $rate_result['rate_per_minute'];

    $total_pay = $total_minutes * $rate_per_minute;

    // Update time_out, total_minutes, and total_pay
    $stmt = $conn->prepare("UPDATE attendance SET time_out = ?, total_minutes = ?, total_pay = ? WHERE id = ?");
    $stmt->bind_param("siii", $time_out, $total_minutes, $total_pay, $log['id']);

    if($stmt->execute()){
        header("Location: timeout.php?success=1");
        exit();
    } else {
        header("Location: timeout.php?error=db");
        exit();
    }

    $stmt->close();
    $check->close();
    $rate_res->close();
} else {
    header("Location: timeout.php");
    exit();
}
?>
