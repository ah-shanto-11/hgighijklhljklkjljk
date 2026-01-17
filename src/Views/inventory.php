<div class="container" style="padding-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Inventory Management</h1>
        <button id="addBtn" class="btn btn-primary" style="width: auto;">+ Add Medicine</button>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success" style="background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0;">
            Operation successful!
        </div>
    <?php endif; ?>
    
    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?php 
                if($_GET['error'] == 'dependency') {
                    echo "Cannot delete: This medicine has associated sales history.";
                } else {
                    echo "Operation failed.";
                }
            ?>
        </div>
    <?php endif; ?>

    <div class="card" style="max-width: 100%; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                    <th style="padding: 1rem;">Name</th>
                    <th style="padding: 1rem;">SKU</th>
                    <th style="padding: 1rem;">Stock</th>
                    <th style="padding: 1rem;">Buy Price</th>
                    <th style="padding: 1rem;">Sell Price</th>
                    <th style="padding: 1rem;">Expiry</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 1rem;"><?php echo htmlspecialchars($row['name']); ?></td>
                    <td style="padding: 1rem;"><?php echo htmlspecialchars($row['sku']); ?></td>
                    <td style="padding: 1rem; font-weight: bold; <?php echo $row['stock_quantity'] < 10 ? 'color: var(--error-color);' : ''; ?>">
                        <?php echo htmlspecialchars($row['stock_quantity']); ?>
                    </td>
                    <td style="padding: 1rem;">৳<?php echo htmlspecialchars($row['buy_price']); ?></td>
                    <td style="padding: 1rem;">৳<?php echo htmlspecialchars($row['sell_price']); ?></td>
                    <td style="padding: 1rem;"><?php echo htmlspecialchars($row['expiry_date']); ?></td>
                    <td style="padding: 1rem;">
                        <button class="btn btn-primary edit-btn" style="width: auto; padding: 0.5rem 1rem; font-size: 0.875rem;"
                            data-id="<?php echo $row['id']; ?>"
                            data-name="<?php echo htmlspecialchars($row['name']); ?>"
                            data-sku="<?php echo htmlspecialchars($row['sku']); ?>"
                            data-stock="<?php echo htmlspecialchars($row['stock_quantity']); ?>"
                            data-buy="<?php echo htmlspecialchars($row['buy_price']); ?>"
                            data-sell="<?php echo htmlspecialchars($row['sell_price']); ?>"
                            data-expiry="<?php echo htmlspecialchars($row['expiry_date']); ?>"
                        >Edit</button>
                        <a href="index.php?action=delete_medicine&id=<?php echo $row['id']; ?>" 
                           class="btn" style="width: auto; padding: 0.5rem 1rem; font-size: 0.875rem; background-color: var(--error-color); color: white; display: inline-block;"
                           onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div id="addModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);">
    <div class="modal-content" style="background-color: #fefefe; margin: 10% auto; padding: 2rem; border: 1px solid #888; width: 100%; max-width: 500px; border-radius: var(--border-radius);">
        <span class="close" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
        <h2 style="margin-bottom: 1.5rem;">Add Medicine</h2>
        <form method="POST" action="index.php?action=add_medicine">
            <div class="form-group"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
            <div class="form-group"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control"></div>
            <div class="form-group"><label class="form-label">Stock</label><input type="number" name="stock_quantity" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Buy Price</label><input type="number" step="0.01" name="buy_price" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Sell Price</label><input type="number" step="0.01" name="sell_price" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Expiry Date</label><input type="date" name="expiry_date" class="form-control"></div>
            <button type="submit" class="btn btn-primary mt-4">Save</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);">
    <div class="modal-content" style="background-color: #fefefe; margin: 10% auto; padding: 2rem; border: 1px solid #888; width: 100%; max-width: 500px; border-radius: var(--border-radius);">
        <span class="close-edit" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
        <h2 style="margin-bottom: 1.5rem;">Edit Medicine</h2>
        <form method="POST" action="index.php?action=edit_medicine">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-group"><label class="form-label">Name</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
            <div class="form-group"><label class="form-label">SKU</label><input type="text" name="sku" id="edit_sku" class="form-control"></div>
            <div class="form-group"><label class="form-label">Stock</label><input type="number" name="stock_quantity" id="edit_stock" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Buy Price</label><input type="number" step="0.01" name="buy_price" id="edit_buy" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Sell Price</label><input type="number" step="0.01" name="sell_price" id="edit_sell" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Expiry Date</label><input type="date" name="expiry_date" id="edit_expiry" class="form-control"></div>
            <button type="submit" class="btn btn-primary mt-4">Update</button>
        </form>
    </div>
</div>
