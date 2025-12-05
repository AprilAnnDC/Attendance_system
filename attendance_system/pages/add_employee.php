<?php 
include "../db.php"; 
$message = "";

if(isset($_POST['add_employee'])) {
    $fullname = trim($_POST['fullname']);
    $rate_per_hour = floatval($_POST['rate_per_hour']);

    if($fullname != "" && $rate_per_hour > 0){
        $stmt = $conn->prepare("INSERT INTO employees (name, rate_per_minute) VALUES (?, ?)");
        $stmt->bind_param("sd", $fullname, $rate_per_hour);
        if($stmt->execute()){
            $message = "Employee added successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Please fill all fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Employee</title>
<link rel="stylesheet" href="../style.css?v=22">
</head>
<body>

<div class="container">

    <div class="home-header">
        <h2>➕ Add Employee</h2>
        <p>Fill in the details to add a new employee</p>
    </div>

    <div class="buttons">
        <a href="../index.php">🏠 Home</a>
        <a href="timein.php">⏰ Time In</a>
        <a href="timeout.php">⏰ Time Out</a>
        <a href="remove_employee.php">❌ Remove Employee</a>
        <a href="view_log.php">📄 View Log</a>
    </div>

    <?php if($message != ""): ?>
        <p style="color:green;font-weight:bold;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="fullname">Employee Name:</label>
        <input type="text" name="fullname" id="fullname" placeholder="Enter full name" required>

        <label for="rate_per_hour">Rate per Hour (₱):</label>
        <input type="number" name="rate_per_hour" id="rate_per_hour" step="0.01" placeholder="Enter rate per hour" required>

        <button type="submit" name="add_employee">Add Employee</button>
    </form>

</div>
</body>
</html>
