<?php
session_start();
include "db.php";

if (!isset($_SESSION['payment_id'])) {
    header("Location: payment.php");
    exit;
}

$payment_id = $_SESSION['payment_id'];
$stmt = $conn->prepare("SELECT * FROM payments WHERE id=?");
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$res = $stmt->get_result();
$payment = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Receipt</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
    .receipt { background: #fff; padding: 25px; border-radius: 10px; width: 400px; margin: auto; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
    h2 { text-align: center; color: #333; }
    p { margin: 8px 0; }
    button { background: #28a745; color: #fff; padding: 10px; border: none; border-radius: 5px; margin-top: 15px; cursor: pointer; width: 100%; }
    button:hover { background: #218838; }
  </style>
  <script>
    function printReceipt() {
      window.print();
    }
  </script>
</head>
<body>
  <div class="receipt">
    <h2>Payment Receipt</h2>
    <p><b>Receipt No:</b> <?= $payment['id'] ?></p>
    <p><b>School Name:</b> <?= $payment['schoolname'] ?></p>
    <p><b>Student Name:</b> <?= $payment['studentname'] ?></p>
    <p><b>Student ID:</b> <?= $payment['studentid'] ?></p>
    <p><b>Amount Paid:</b> <?= $payment['amount'] ?> Birr</p>
    <p><b>Date:</b> <?= $payment['pay_date'] ?></p>
    <button onclick="printReceipt()">Print Receipt</button>
  </div>
</body>
</html>