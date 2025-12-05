<?php
include "../db.php";
?>
<link rel="stylesheet" href="../style.css">

<div class="container">
    <div class="home-header">
        <h2>📄 Attendance Log</h2>
        <p>All employee attendance records</p>
    </div>

    <div class="buttons">
        <a href="../index.php">🏠 Back to Home</a>
    </div>

    <table>
        <tr>
            <th>Date</th>
            <th>Employee Name</th>
            <th>Time In</th>
            <th>Time Out</th>
            <th>Total Minutes</th>
            <th>Total Pay (₱)</th>
        </tr>

        <?php
        $res = $conn->query("
            SELECT a.*, e.name, e.rate_per_minute
            FROM attendance a
            JOIN employees e ON a.employee_id = e.id
            ORDER BY a.date_log DESC, e.name
        ");

        if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
                $total_minutes = $row['total_minutes'] ?? 0;
                $total_pay = $total_minutes * $row['rate_per_minute'];
                echo "<tr>";
                echo "<td>{$row['date_log']}</td>";
                echo "<td>{$row['name']}</td>";
                echo "<td>{$row['time_in']}</td>";
                echo "<td>" . ($row['time_out'] ?? '-') . "</td>";
                echo "<td>{$total_minutes}</td>";
                echo "<td>₱" . number_format($total_pay, 2) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No attendance records found.</td></tr>";
        }
        ?>
    </table>
</div>
