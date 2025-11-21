<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Expense Report</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Expense Report</h2>
  <?php
  $result = $conn->query("SELECT SUM(amount) AS total FROM expenses");
  $row = $result->fetch_assoc();
  echo "<h3>Total Expense: Rs. " . $row['total'] . "</h3>";
  ?>
  <a href="view_expenses.php">Back</a>
</body>
</html>
