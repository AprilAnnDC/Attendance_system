<?php
include "../db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Attendance Log</title>
<link rel="stylesheet" href="../style.css?v=21">
</head>
<body>

<div class="container">

    <div class="home-header">
        <h2>📄 Attendance Log</h2>
        <p>Daily employee attendance and payroll computation</p>
    </div>

    <div class="buttons">
    <a href="../index.php">🏠 Home</a>
    <a href="timein.php">⏰ Time In</a>
    <a href="timeout.php">⏰ Time Out</a>
    <a href="remove_employee.php">❌ Remove Employee</a>
    <a href="view_log.php">📄 View Logs</a>
</div>
    
    <table>
    <tr>
        <th>Employee Name</th>
        <th>Rate (₱/min)</th>
        <th>Time In</th>
        <th>Time Out</th>
        <th>Total Minutes</th>
        <th>Pay (₱)</th>
    </tr>

    <?php
    $res = $conn->query("
        SELECT e.name, e.rate_per_minute, a.time_in, a.time_out, a.total_minutes
        FROM attendance a
        JOIN employees e ON a.employee_id = e.id
        ORDER BY a.date_log DESC, e.name
    ");

    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {

            $rate = $row['rate_per_minute'] ?? 0;
            $minutes = $row['total_minutes'] ?? 0;
            $pay = $rate * $minutes;

            echo "<tr>
                <td>{$row['name']}</td>
                <td>₱" . number_format($rate, 2) . "</td>
                <td>{$row['time_in']}</td>
                <td>" . ($row['time_out'] ?? '-') . "</td>
                <td>{$minutes}</td>
                <td>₱" . number_format($pay, 2) . "</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='6' style='text-align:center;'>No records available.</td></tr>";
    }
    ?>
    </table>

</div>

</body>
</html>
