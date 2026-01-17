<?php
include_once __DIR__ . '/../Models/Medicine.php';
include_once __DIR__ . '/../../config/database.php';

class InventoryController {
    private $db;
    private $medicine;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->medicine = new Medicine($this->db);
    }

    public function index() {
        $stmt = $this->medicine->readAll();
        include __DIR__ . '/../Views/inventory.php';
    }

    public function add() {
        if ($_POST) {
            $this->medicine->name = $_POST['name'];
            $this->medicine->sku = $_POST['sku'];
            $this->medicine->stock_quantity = $_POST['stock_quantity'];
            $this->medicine->buy_price = $_POST['buy_price'];
            $this->medicine->sell_price = $_POST['sell_price'];
            $this->medicine->expiry_date = $_POST['expiry_date'];

            if ($this->medicine->create()) {
                header("Location: index.php?page=inventory&success=created");
            } else {
                header("Location: index.php?page=inventory&error=failed");
            }
        }
    }

    public function delete($id) {
        $this->medicine->id = $id;
        $result = $this->medicine->delete();
        
        if ($result === true) {
            header("Location: index.php?page=inventory&success=deleted");
        } elseif ($result === "dependency") {
            header("Location: index.php?page=inventory&error=dependency");
        } else {
            header("Location: index.php?page=inventory&error=failed");
        }
    }
    
    public function update() {
        if ($_POST) {
            $this->medicine->id = $_POST['id'];
            $this->medicine->name = $_POST['name'];
            $this->medicine->sku = $_POST['sku'];
            $this->medicine->stock_quantity = $_POST['stock_quantity'];
            $this->medicine->buy_price = $_POST['buy_price'];
            $this->medicine->sell_price = $_POST['sell_price'];
            $this->medicine->expiry_date = $_POST['expiry_date'];

            if ($this->medicine->update()) {
                header("Location: index.php?page=inventory&success=updated");
            } else {
                header("Location: index.php?page=inventory&error=failed");
            }
        }
    }
}
?>
