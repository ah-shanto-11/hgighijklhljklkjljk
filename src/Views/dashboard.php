<?php
// Fetch Stats
$db = (new Database())->getConnection();

// Total Sales
$stmt = $db->query("SELECT SUM(total_amount) as total FROM sales");
$total_sales = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Low Stock
$stmt = $db->query("SELECT COUNT(*) as count FROM medicines WHERE stock_quantity < 10");
$low_stock = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total Medicines
$stmt = $db->query("SELECT COUNT(*) as count FROM medicines");
$total_medicines = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
?>

<div class="container" style="padding-top: 2rem;">
    <h1>Dashboard</h1>
    <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
        <div class="card" style="border-left: 5px solid var(--primary-color);">
            <h3>Total Sales</h3>
            <p style="font-size: 2.5rem; font-weight: bold; color: var(--text-color); margin-top: 0.5rem;">
                ৳<?php echo number_format($total_sales, 2); ?>
            </p>
            <p class="text-muted">Lifetime revenue</p>
        </div>
        
        <div class="card" style="border-left: 5px solid var(--error-color);">
            <h3>Low Stock Items</h3>
            <p style="font-size: 2.5rem; font-weight: bold; color: var(--error-color); margin-top: 0.5rem;">
                <?php echo $low_stock; ?>
            </p>
            <p class="text-muted">Items with < 10 stock</p>
        </div>
        
        <div class="card" style="border-left: 5px solid var(--success-color);">
            <h3>Total Medicines</h3>
            <p style="font-size: 2.5rem; font-weight: bold; color: var(--success-color); margin-top: 0.5rem;">
                <?php echo $total_medicines; ?>
            </p>
            <p class="text-muted">Distinct products</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="margin-top: 3rem;">
        <h3>Quick Actions</h3>
        <div style="display: flex; gap: 1rem; margin-top: 1rem;">
            <a href="index.php?page=inventory" class="btn btn-primary" style="width: auto;">Manage Inventory</a>
            <a href="index.php?page=pos" class="btn btn-primary" style="width: auto;">Open POS</a>
        </div>
    </div>
</div>
