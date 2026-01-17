<?php
class Sale {
    private $conn;
    private $table_name = "sales";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $items, $total_amount) {
        try {
            $this->conn->beginTransaction();

            // 1. Insert Sale
            $query = "INSERT INTO " . $this->table_name . " SET user_id=:user_id, total_amount=:total_amount";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":total_amount", $total_amount);
            $stmt->execute();
            $sale_id = $this->conn->lastInsertId();

            // 2. Insert Sale Items and Deduct Stock
            foreach($items as $item) {
                // Check Stock first (optional safety, UI handles logic too but good to double check)
                $check_sql = "SELECT stock_quantity FROM medicines WHERE id = ?";
                $check_stmt = $this->conn->prepare($check_sql);
                $check_stmt->execute([$item['id']]);
                $stock = $check_stmt->fetchColumn();

                if($stock < $item['quantity']) {
                    throw new Exception("Insufficient stock for medicine ID: " . $item['id']);
                }

                // Insert Item
                $item_sql = "INSERT INTO sale_items (sale_id, medicine_id, quantity, price_at_sale) VALUES (?, ?, ?, ?)";
                $item_stmt = $this->conn->prepare($item_sql);
                $item_stmt->execute([$sale_id, $item['id'], $item['quantity'], $item['price']]);

                // Update Stock
                $update_sql = "UPDATE medicines SET stock_quantity = stock_quantity - ? WHERE id = ?";
                $update_stmt = $this->conn->prepare($update_sql);
                $update_stmt->execute([$item['quantity'], $item['id']]);
            }

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollBack();
            // In production, log error. For now, we return false or rethrow?
            // Returning false makes controller generic error.
            return false;
        }
    }
}
?>
