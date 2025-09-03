<?php
session_start();
include "db.php";

// Only Admin can access
if (!isset($_SESSION['User_ID']) || $_SESSION['Role'] != 'Admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - East West Cafe</title>
<style>
body { font-family: 'Segoe UI', sans-serif; margin:0; background: linear-gradient(135deg,#4e2a84,#ff914d); color:#fff; }
header { background: rgba(0,0,0,0.4); padding:20px; text-align:center; backdrop-filter: blur(10px); position: relative; }
header h1 { margin:0; font-size:2rem; }
.logout { position: absolute; top:20px; right:20px; background:linear-gradient(135deg,#ff6a00,#ee0979); padding:10px 20px; border:none; border-radius:20px; color:#fff; cursor:pointer; text-decoration:none; }
.container { display:flex; flex-direction:column; align-items:center; justify-content:center; height:80vh; gap:30px; }
.option-btn { padding:20px 40px; border:none; border-radius:20px; background: linear-gradient(135deg,#ff6a00,#ee0979); color:#fff; font-size:1.2rem; cursor:pointer; text-decoration:none; transition:0.3s; }
.option-btn:hover { transform: scale(1.05); box-shadow:0 6px 20px rgba(0,0,0,0.3); }
.logout-big { background: linear-gradient(135deg,#ff0000,#ff6a00); }
</style>
</head>
<body>

<header>
    <h1>Admin Dashboard</h1>
    <a href="logout.php" class="logout">Logout</a>
</header>

<div class="container">
    <a href="admin_users.php" class="option-btn">Manage Users</a>
    <a href="admin_menu.php" class="option-btn">Manage Menu</a>
    <a href="admin_orders.php" class="option-btn">Manage Orders</a>
    <a href="logout.php" class="option-btn logout-big">Logout</a>
</div>

</body>
</html>
