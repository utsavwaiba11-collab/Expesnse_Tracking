<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>View Expenses</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>All Expenses</h2>
  <table border="1">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Amount</th>
      <th>Date</th>
      <th>Action</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM expenses");
    while($row = $result->fetch_assoc()){
      echo "<tr>
              <td>{$row['id']}</td>
              <td>{$row['name']}</td>
              <td>{$row['amount']}</td>
              <td>{$row['date']}</td>
              <td><a href='delete_expense.php?id={$row['id']}'>Delete</a></td>
            </tr>";
    }
    ?>
  </table>
  <br>
  <a href="index.php">Add New Expense</a>
</body>
</html>
