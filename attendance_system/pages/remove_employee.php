<?php
include "../db.php";

$success_msg = '';
$error_msg = '';

if (isset($_GET['success'])) $success_msg = "Employee removed successfully!";
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'invalid':
            $error_msg = "Invalid employee selected.";
            break;
        case 'db':
            $error_msg = "Database error occurred.";
            break;
    }
}

// Fetch employees for dropdown
$employees = $conn->query("SELECT id, name FROM employees ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Remove Employee</title>
<link rel="stylesheet" href="../style.css?v=26">
</head>
<body>

<div class="container">

    <!-- Header -->
    <div class="home-header">
        <h2>❌ Remove Employee</h2>
        <p>Select an employee to remove from the system</p>
    </div>

    <!-- Navigation Buttons -->
    <div class="buttons">
    <a href="../index.php">🏠 Home</a>
    <a href="timein.php">⏰ Time In</a>
    <a href="timeout.php">⏰ Time Out</a>
    <a href="remove_employee.php">❌ Remove Employee</a>
    <a href="view_log.php">📄 View Logs</a>
</div>


    <!-- Messages -->
    <?php
    if ($success_msg) echo "<p style='color:green; font-weight:bold;'>$success_msg</p>";
    if ($error_msg) echo "<p style='color:red; font-weight:bold;'>$error_msg</p>";
    ?>

    <!-- Remove Employee Form -->
    <form method="POST" action="process_remove_employee.php">
        <label for="employee_id">Select Employee:</label>
        <select name="employee_id" id="employee_id" required>
            <option value="">-- Select Employee --</option>
            <?php
            if ($employees->num_rows > 0) {
                while ($row = $employees->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['name']}</option>";
                }
            }
            ?>
        </select>
        <button type="submit" name="remove">Remove Employee</button>
    </form>

</div>

</body>
</html>
