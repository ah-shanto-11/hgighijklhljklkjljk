<?php
include_once './config/database.php';

$database = new Database();
$db = $database->getConnection();

if ($db) {
    try {
        // Users Table
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'staff') DEFAULT 'staff',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $db->exec($sql);
        echo "Users table created successfully.<br>";

        // Medicines Table
        $sql = "CREATE TABLE IF NOT EXISTS medicines (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            sku VARCHAR(50) UNIQUE,
            stock_quantity INT NOT NULL DEFAULT 0,
            buy_price DECIMAL(10, 2) NOT NULL,
            sell_price DECIMAL(10, 2) NOT NULL,
            expiry_date DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $db->exec($sql);
        echo "Medicines table created successfully.<br>";

        // Sales Table
        $sql = "CREATE TABLE IF NOT EXISTS sales (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            total_amount DECIMAL(10, 2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id)
        )";
        $db->exec($sql);
        echo "Sales table created successfully.<br>";

        // Sale Items Table
        $sql = "CREATE TABLE IF NOT EXISTS sale_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            sale_id INT,
            medicine_id INT,
            quantity INT NOT NULL,
            price_at_sale DECIMAL(10, 2) NOT NULL,
            FOREIGN KEY (sale_id) REFERENCES sales(id),
            FOREIGN KEY (medicine_id) REFERENCES medicines(id)
        )";
        $db->exec($sql);
        echo "Sale Items table created successfully.<br>";
        
        // Seed Admin User
        $username = "admin";
        $password = password_hash("admin123", PASSWORD_DEFAULT);
        $role = "admin";
        
        $check = $db->prepare("SELECT id FROM users WHERE username = :username");
        $check->bindParam(':username', $username);
        $check->execute();
        
        if($check->rowCount() == 0) {
            $stmt = $db->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':role', $role);
            if($stmt->execute()) {
                echo "Admin user seeded successfully.<br>";
            } else {
                echo "Failed to seed admin user.<br>";
            }
        } else {
             echo "Admin user already exists.<br>";
        }

    } catch(PDOException $e) {
        echo "Error creating tables: " . $e->getMessage();
    }
} else {
    echo "Database connection failed.";
}
?>
