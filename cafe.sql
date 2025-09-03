-- =====================================
-- Cafe Management System - DDL Script
-- =====================================

-- Drop tables if they already exist (to avoid errors on re-run)
DROP TABLE IF EXISTS Order_Details;
DROP TABLE IF EXISTS Orders;
DROP TABLE IF EXISTS Menu_Item;
DROP TABLE IF EXISTS Users;

-- ==============================
-- 1. USERS Table (Student/Admin)
-- ==============================
CREATE TABLE Users (
    User_ID INT PRIMARY KEY AUTO_INCREMENT,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Password VARCHAR(100) NOT NULL,
    Role ENUM('Student', 'Admin') NOT NULL
);

-- ==============================
-- 2. MENU ITEM Table
-- ==============================
CREATE TABLE Menu_Item (
    Item_ID INT PRIMARY KEY AUTO_INCREMENT,
    Item_Name VARCHAR(100) NOT NULL,
    Image_URL VARCHAR(255),         -- stores path/URL
    Image LONGBLOB,                 -- stores actual image file in binary
    Price DECIMAL(10,2) NOT NULL,
    Availability BOOLEAN DEFAULT TRUE,
    Added_By INT,
    FOREIGN KEY (Added_By) REFERENCES Users(User_ID)
);


-- ==============================
-- 3. ORDERS Table
-- ==============================
CREATE TABLE Orders (
    Order_ID INT PRIMARY KEY AUTO_INCREMENT,
    Order_Date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    Status ENUM('Pending', 'Preparing', 'Completed', 'Cancelled') DEFAULT 'Pending',
    Payment_Status ENUM('Pending', 'Paid', 'Failed', 'Refunded') DEFAULT 'Pending',
    User_ID INT,
    FOREIGN KEY (User_ID) REFERENCES Users(User_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- ==============================
-- 4. ORDER DETAILS Table
-- ==============================
CREATE TABLE Order_Details (
    OrderDetail_ID INT PRIMARY KEY AUTO_INCREMENT,
    Order_ID INT,
    Item_ID INT,
    Quantity INT NOT NULL CHECK (Quantity > 0),
    FOREIGN KEY (Order_ID) REFERENCES Orders(Order_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    FOREIGN KEY (Item_ID) REFERENCES Menu_Item(Item_ID)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

INSERT INTO Menu_Item (Item_Name, Image_URL, Price, Availability, Added_By)
VALUES
('Burger', 'images/burger.jpg', 120.00, TRUE, 1),
('Pizza', 'images/pizza.jpg', 350.00, TRUE, 1),
('Pasta', 'images/pasta.jpg', 250.00, TRUE, 1),
('Sandwich', 'images/sandwich.jpg', 80.00, TRUE, 1),
('Coffee', 'images/coffee.jpg', 50.00, TRUE, 1),
('Fried Rice', 'images/friedrice.jpg', 200.00, TRUE, 1),
('Noodles', 'images/noodles.jpg', 180.00, TRUE, 1),
('Chicken Roll', 'images/chickenroll.jpg', 100.00, FALSE, 1),
('Momos', 'images/momos.jpg', 150.00, TRUE, 1),
('Ice Cream', 'images/icecream.jpg', 90.00, TRUE, 1);
