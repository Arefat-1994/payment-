<?php
$conn = new mysqli("localhost", "root", "", "school");
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
echo "✅ Connected to database successfully.";
?>
