<?php
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Attendance System</title>
<link rel="stylesheet" href="style.css?v=25">
</head>
<body>

<div class="container">

    <h2>Employee Attendance - Today</h2>
    <p>View the latest attendance and payroll for today</p>

    <!-- Buttons -->
    <div class="buttons">
        <a href="pages/add_employee.php">➕ Add Employee</a>
        <a href="pages/timein.php">⏰ Time In</a>
        <a href="pages/timeout.php">⏰ Time Out</a>
        <a href="pages/remove_employee.php">❌ Remove Employee</a>
        <a href="pages/view_log.php">📄 View Logs</a>
    </div>

    <!-- Attendance Table -->
    <table>
        <tr>
            <th>Employee</th>
            <th>Time In</th>
            <th>Time Out</th>
            <th>Total Minutes</th>
            <th>Total Pay (₱)</th>
        </tr>

        <?php
        $today = date("Y-m-d");
        $res = $conn->query("
            SELECT a.*, e.name, e.rate_per_minute 
            FROM attendance a
            JOIN employees e ON a.employee_id = e.id
            WHERE a.date_log='$today'
            ORDER BY e.name
        ");

        if($res->num_rows > 0){
            while($row = $res->fetch_assoc()){
                echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['time_in']}</td>
                    <td>".($row['time_out'] ?? '-')."</td>
                    <td>{$row['total_minutes']}</td>
                    <td>₱".number_format($row['total_pay'],2)."</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>No attendance records for today.</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
