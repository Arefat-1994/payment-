<?php
include "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname   = $_POST["fullname"];
    $schoolname = $_POST["schoolname"];
    $schoolid   = $_POST["schoolid"];
    $gradelevel = $_POST["gradelevel"];
    $username   = $_POST["username"];
    $password   = md5($_POST["password"]); // hashed

    $check = $conn->prepare("SELECT * FROM Geeze WHERE username=? OR schoolid=?");
    $check->bind_param("ss", $username, $schoolid);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "❌ Username or School ID already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO Geeze(fullname,schoolname,schoolid,gradelevel,username,password) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $fullname, $schoolname, $schoolid, $gradelevel, $username, $password);
        $stmt->execute();
        $message = "✅ Registration successful!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Awash School Payment</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .form-container { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); width: 350px; }
    h2 { text-align: center; color: #333; }
    input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px; }
    button { background: #007bff; color: white; border: none; padding: 10px; border-radius: 5px; width: 100%; cursor: pointer; }
    button:hover { background: #0056b3; }
    .msg { text-align: center; color: red; margin-top: 10px; }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Student Registration</h2>
    <form method="POST">
      <input type="text" name="fullname" placeholder="Full Name" required>
      <input type="text" name="schoolname" placeholder="School Name" required>
      <input type="text" name="schoolid" placeholder="School ID" required>
      <input type="text" name="gradelevel" placeholder="Grade Level" required>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Register</button>
    </form>
    <div class="msg"><?= $message ?></div>
    <p style="text-align:center;margin-top:10px;">Already registered? <a href="login.php">Login</a></p>
  </div>
</body>
</html>