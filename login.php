<?php
session_start();
include "db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = md5($_POST["password"]);

    $stmt = $conn->prepare("SELECT * FROM Geeze WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        header("Location: payment.php");
        exit;
    } else {
        $error = "❌ Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Awash School Payment</title>
  <style>
    body { font-family: Arial, sans-serif;
         background: #eef2f7; 
         display: flex; 
         justify-content: center; 
         align-items: center; height: 100vh; 
        }
    .form-container { background: #fff;
         padding: 25px;
          border-radius: 10px;
           box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            width: 350px;
         }
    h2 { text-align: center; 
        color: #333; 
    }
    input, button { width: 100%;
         padding: 10px; margin: 8px 0;
          border-radius: 5px;
         }
    input { border: 1px solid #ccc;
     }
    button { background: #28a745; color: white;
         border: none; cursor: pointer;
         }
    button:hover { background: #218838;
     }
    .msg { text-align: center; color: red; margin-top: 10px;
     }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Login</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <div class="msg"><?= $error ?></div>
    <p style="text-align:center;margin-top:10px;">New student? <a href="register.php">Register</a></p>
  </div>
</body>
</html>