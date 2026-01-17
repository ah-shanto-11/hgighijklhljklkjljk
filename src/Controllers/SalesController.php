<?php
include_once __DIR__ . '/../Models/Sale.php';
include_once __DIR__ . '/../Models/Medicine.php'; // Need to load medicines for POS view
include_once __DIR__ . '/../../config/database.php';

class SalesController {
    private $db;
    private $sale;
    private $medicine;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->sale = new Sale($this->db);
        $this->medicine = new Medicine($this->db);
    }

    public function index() {
        // Load medicines for the search/dropdown
        $stmt = $this->medicine->readAll();
        // Convert to array for easier JS handling
        $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include __DIR__ . '/../Views/pos.php';
    }

    public function checkout() {
        // Expecting JSON input
        $data = json_decode(file_get_contents("php://input"), true);
        
        if ($data && isset($data['items']) && !empty($data['items'])) {
            $user_id = $_SESSION['user_id'];
            $total = $data['total'];
            $items = $data['items']; // Assuming items have id, quantity, price

            if ($this->sale->create($user_id, $items, $total)) {
                echo json_encode(['status' => 'success', 'message' => 'Sale processed successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Transaction failed']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
        }
    }
}
?>
