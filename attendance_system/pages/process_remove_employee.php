<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "../db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = intval($_POST['employee_id']);

    // Delete attendance records first
    $stmt = $conn->prepare("DELETE FROM attendance WHERE employee_id = ?");
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $stmt->close();

    // Then delete the employee
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $employee_id);
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: ../index.php"); // redirect to home
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
