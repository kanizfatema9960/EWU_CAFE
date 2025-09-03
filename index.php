<?php
// index.php - Landing page for EAST WEST CAFE
session_start();

// If user is already logged in, redirect them (optional)
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>East West Cafe</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      background: linear-gradient(135deg, #4e2a84, #ff914d);
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      text-align: center;
      background: rgba(255, 255, 255, 0.1);
      padding: 60px;
      border-radius: 20px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      color: #fff;
      width: 90%;
      max-width: 450px;
    }

    h1 {
      font-size: 2.5rem;
      margin-bottom: 10px;
      font-weight: bold;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.4);
    }

    h2 {
      font-size: 3rem;
      margin-bottom: 20px;
      font-weight: bold;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.4);
    }

    p {
      margin-bottom: 30px;
      font-size: 1.1rem;
      opacity: 0.9;
    }

    .btn {
      display: inline-block;
      padding: 14px 35px;
      margin: 10px;
      font-size: 1rem;
      font-weight: bold;
      text-decoration: none;
      border-radius: 30px;
      transition: 0.3s ease-in-out;
      color: #fff;
      background: linear-gradient(135deg, #ff6a00, #ee0979);
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }

    .btn:hover {
      transform: scale(1.1);
      box-shadow: 0 6px 18px rgba(0,0,0,0.4);
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>EAST WEST UNIVERSITY</h1>
    <h2>CAFE</h2>
    <p>Welcome to the most stylish cafe in town.<br>Join us and explore delicious moments!</p>
    <a href="register.php" class="btn">Register</a>
    <a href="login.php" class="btn">Login</a>
  </div>
</body>
</html>

