<?php
include "../db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $rate = isset($_POST['rate']) ? floatval($_POST['rate']) : 0;

    if ($name === '' || $rate <= 0) {
        die("Please fill all fields correctly. <a href='add_employee.php'>Back</a>");
    }

    $stmt = $conn->prepare("INSERT INTO employees (name, rate_per_minute) VALUES (?, ?)");
    $stmt->bind_param("sd", $name, $rate);

    if ($stmt->execute()) {
        echo "Employee saved successfully! <a href='add_employee.php'>Add another</a> | <a href='../index.php'>Home</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
