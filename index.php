<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Expense Tracker</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Expense Tracker</h2>
  <form method="POST" action="add_expense.php">
    <input type="text" name="name" placeholder="Expense Name" required>
    <input type="number" name="amount" placeholder="Amount" required>
    <input type="date" name="date" required>
    <button type="submit">Add Expense</button>
  </form>

  <a href="view_expenses.php">View All Expenses</a>
</body>
</html>
