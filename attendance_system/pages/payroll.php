<?php
include "../db.php";
?>
<link rel="stylesheet" href="../style.css?v=6">

<div class="container">
    <h2>Payroll Summary</h2>
    <a href="../index.php" class="button">← Back to Home</a>

    <table>
        <tr>
            <th>Employee</th>
            <th>Date</th>
            <th>Time In</th>
            <th>Time Out</th>
            <th>Total Minutes</th>
            <th>Pay (₱)</th>
        </tr>

        <?php
        $sql = "SELECT a.*, e.name, e.rate_per_minute
                FROM attendance a
                JOIN employees e ON a.employee_id = e.id
                ORDER BY a.date_log DESC, e.name";
        $res = $conn->query($sql);

        if($res->num_rows > 0){
            while ($row = $res->fetch_assoc()) {
                $time_in = $row['time_in'] ?? '-';
                $time_out = $row['time_out'] ?? '-';
                $total_minutes = $row['total_minutes'] ?? 0;
                $pay = round($total_minutes * $row['rate_per_minute'], 2);

                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['date_log']}</td>
                        <td>{$time_in}</td>
                        <td>{$time_out}</td>
                        <td>{$total_minutes}</td>
                        <td>₱" . number_format($pay, 2) . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No attendance records found.</td></tr>";
        }
        ?>
    </table>
</div>
