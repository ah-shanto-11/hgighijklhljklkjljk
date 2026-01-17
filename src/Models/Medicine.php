<?php
class Medicine {
    private $conn;
    private $table_name = "medicines";

    public $id;
    public $name;
    public $sku;
    public $stock_quantity;
    public $buy_price;
    public $sell_price;
    public $expiry_date;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                SET name=:name, sku=:sku, stock_quantity=:stock_quantity, 
                    buy_price=:buy_price, sell_price=:sell_price, expiry_date=:expiry_date";
        
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->sku = htmlspecialchars(strip_tags($this->sku));
        $this->stock_quantity = htmlspecialchars(strip_tags($this->stock_quantity));
        $this->buy_price = htmlspecialchars(strip_tags($this->buy_price));
        $this->sell_price = htmlspecialchars(strip_tags($this->sell_price));
        $this->expiry_date = htmlspecialchars(strip_tags($this->expiry_date));

        // Bind
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":sku", $this->sku);
        $stmt->bindParam(":stock_quantity", $this->stock_quantity);
        $stmt->bindParam(":buy_price", $this->buy_price);
        $stmt->bindParam(":sell_price", $this->sell_price);
        $stmt->bindParam(":expiry_date", $this->expiry_date);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                SET name=:name, sku=:sku, stock_quantity=:stock_quantity, 
                    buy_price=:buy_price, sell_price=:sell_price, expiry_date=:expiry_date
                WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->sku = htmlspecialchars(strip_tags($this->sku));
        $this->stock_quantity = htmlspecialchars(strip_tags($this->stock_quantity));
        $this->buy_price = htmlspecialchars(strip_tags($this->buy_price));
        $this->sell_price = htmlspecialchars(strip_tags($this->sell_price));
        $this->expiry_date = htmlspecialchars(strip_tags($this->expiry_date));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":sku", $this->sku);
        $stmt->bindParam(":stock_quantity", $this->stock_quantity);
        $stmt->bindParam(":buy_price", $this->buy_price);
        $stmt->bindParam(":sell_price", $this->sell_price);
        $stmt->bindParam(":expiry_date", $this->expiry_date);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        // 1. Check for dependencies in sale_items
        $check_query = "SELECT COUNT(*) FROM sale_items WHERE medicine_id = :id";
        $check_stmt = $this->conn->prepare($check_query);
        
        $this->id = htmlspecialchars(strip_tags($this->id));
        $check_stmt->bindParam(":id", $this->id);
        $check_stmt->execute();

        if ($check_stmt->fetchColumn() > 0) {
            return "dependency";
        }

        // 2. Perform Delete
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->name = $row['name'];
            $this->sku = $row['sku'];
            $this->stock_quantity = $row['stock_quantity'];
            $this->buy_price = $row['buy_price'];
            $this->sell_price = $row['sell_price'];
            $this->expiry_date = $row['expiry_date'];
            return true;
        }
        return false;
    }
}
?>
