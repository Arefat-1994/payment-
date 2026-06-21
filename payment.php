<?php
session_start();
if(!isset($_SESSION['studentid'])) { header("Location: receipt.php"); exit; }
$conn = new mysqli("localhost", "root", "", "School");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentid = $_SESSION['studentid'];
    $studentname = $_SESSION['studentname'];
    $schoolname = $_SESSION['schoolname'];
    $amount = $_POST['amount'];
    $stmt = $conn->prepare("INSERT INTO Payments (studentid, studentname, schoolname, amount) VALUES (?,?,?,?)");
    $stmt->bind_param("sssd", $studentid, $studentname, $schoolname, $amount);
    $stmt->execute();
    $payment_id = $stmt->insert_id;
    header("Location: receipt.php?id=$payment_id"); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Payment Page</title></head>
<body>
<h2>Payment Page</h2>
<form method="POST">
Student Name: <?php echo $_SESSION['studentname']; ?><br>
School Name: <?php echo $_SESSION['schoolname']; ?><br>
Student ID: <?php echo $_SESSION['studentid']; ?><br>
Amount:<input type="number" name="amount" required><br>
<button type="submit">Pay</button>
</form>
</body>
</html>