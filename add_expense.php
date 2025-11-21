<?php
include 'db.php';

$name = $_POST['name'];
$amount = $_POST['amount'];
$date = $_POST['date'];

$sql = "INSERT INTO expenses (name, amount, date) VALUES ('$name', '$amount', '$date')";
if ($conn->query($sql) === TRUE) {
    header("Location: view_expenses.php");
} else {
    echo "Error: " . $conn->error;
}
?>
