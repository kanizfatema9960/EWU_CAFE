<?php
// dashboard.php - Dashboard for EAST WEST CAFE
include "db.php";

// Fetch available menu items from the database
$menu_items = [];
$sql = "SELECT * FROM Menu_Item WHERE Availability = 1"; // only available items
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $menu_items[] = [
            "Item_ID" => $row['Item_ID'], // add Item_ID for ordering
            "name" => $row['Item_Name'],
            "price" => $row['Price'],
            "image" => !empty($row['Image']) ? $row['Image'] : 'images/default.jpg'
        ];
    }
} else {
    die("Database query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - East West Cafe</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: linear-gradient(135deg, #4e2a84, #ff914d);
      color: #fff;
    }
    header {
      background: rgba(0,0,0,0.4);
      padding: 20px;
      text-align: center;
      backdrop-filter: blur(10px);
      position: relative;
    }
    header h1 {
      margin: 0;
      font-size: 2rem;
    }
    .welcome {
      margin-top: 5px;
      font-size: 1rem;
      color: #ffd369;
    }
    .logout {
      position: absolute;
      top: 20px;
      right: 20px;
      background: linear-gradient(135deg, #ff6a00, #ee0979);
      padding: 10px 20px;
      border: none;
      border-radius: 20px;
      color: #fff;
      cursor: pointer;
      text-decoration: none;
    }
    .menu-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      padding: 40px;
    }
    .menu-item {
      background: rgba(255,255,255,0.1);
      border-radius: 20px;
      padding: 20px;
      text-align: center;
      backdrop-filter: blur(12px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.3);
      transition: transform 0.3s;
    }
    .menu-item:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 24px rgba(0,0,0,0.4);
    }
    .menu-item img {
      width: 150px;
      height: 150px;
      border-radius: 15px;
      object-fit: cover;
      margin-bottom: 15px;
    }
    .menu-item h3 {
      margin: 0;
      margin-bottom: 10px;
      font-size: 1.2rem;
    }
    .menu-item p {
      margin: 0;
      font-size: 1rem;
      color: #ffd369;
      font-weight: bold;
    }
    .order-btn {
      margin-top: 10px;
      padding: 8px 16px;
      border: none;
      border-radius: 20px;
      background: linear-gradient(135deg, #ff6a00, #ee0979);
      color: #fff;
      cursor: pointer;
      font-weight: bold;
    }
    .order-btn:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body>

<header>
  <h1>East West Cafe</h1>
  <a href="logout.php" class="logout">Logout</a>
</header>

<div class="menu-container">
  <?php if(!empty($menu_items)): ?>
    <?php foreach($menu_items as $item): ?>
      <div class="menu-item">
        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
        <h3><?php echo $item['name']; ?></h3>
        <p>$<?php echo $item['price']; ?></p>
        <form action="order.php" method="GET">
          <input type="hidden" name="item_id" value="<?php echo $item['Item_ID']; ?>">
          <button type="submit" class="order-btn">Order</button>
        </form>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p style="text-align:center; font-size:1.2rem;">No menu items available.</p>
  <?php endif; ?>
</div>

</body>
</html>
