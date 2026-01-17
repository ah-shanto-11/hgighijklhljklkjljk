<div class="container" style="padding-top: 2rem;">
    <h1>Point of Sale</h1>
    
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-top: 2rem;">
        <!-- Left Column: Search & Medicine List -->
        <div>
            <div class="card" style="margin-bottom: 2rem;">
                <div class="form-group">
                    <label class="form-label">Search Medicine</label>
                    <input type="text" id="medicineSearch" class="form-control" placeholder="Type to search...">
                </div>
                
                <div id="searchResults" style="max-height: 400px; overflow-y: auto; margin-top: 1rem;">
                    <!-- Result items will be injected here -->
                </div>
            </div>
        </div>

        <!-- Right Column: Cart -->
        <div>
            <div class="card">
                <h3 class="card-title">Current Sale</h3>
                
                <div style="max-height: 400px; overflow-y: auto;">
                    <table style="width: 100%; font-size: 0.9rem;">
                        <thead>
                            <tr style="border-bottom: 1px solid #eee;">
                                <th style="text-align: left; padding-bottom: 0.5rem;">Item</th>
                                <th style="text-align: center; padding-bottom: 0.5rem;">Qty</th>
                                <th style="text-align: right; padding-bottom: 0.5rem;">Price</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cartTableBody">
                            <!-- Cart items -->
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 2rem; border-top: 2px solid #eee; padding-top: 1rem;">
                    <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: bold;">
                        <span>Total:</span>
                        <span id="cartTotal">৳0.00</span>
                    </div>
                </div>

                <button id="checkoutBtn" class="btn btn-primary mt-4" disabled>Checkout</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Injected Medicines Data
    const medicines = <?php echo json_encode($medicines); ?>;
    let cart = [];

    const searchInput = document.getElementById('medicineSearch');
    const resultsContainer = document.getElementById('searchResults');
    const cartTableBody = document.getElementById('cartTableBody');
    const cartTotalEl = document.getElementById('cartTotal');
    const checkoutBtn = document.getElementById('checkoutBtn');

    // Search Logic
    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        resultsContainer.innerHTML = '';
        
        if (query.length < 1) return;

        const filtered = medicines.filter(m => m.name.toLowerCase().includes(query) || m.sku.toLowerCase().includes(query));

        filtered.forEach(m => {
            const div = document.createElement('div');
            div.style.padding = '0.75rem';
            div.style.borderBottom = '1px solid #eee';
            div.style.cursor = 'pointer';
            div.style.display = 'flex';
            div.style.justifyContent = 'space-between';
            div.style.alignItems = 'center';

            div.innerHTML = `
                <div>
                    <strong>${m.name}</strong> <small class="text-muted">Available: ${m.stock_quantity}</small>
                </div>
                <div style="color: var(--primary-color); font-weight: 600;">৳${m.sell_price}</div>
            `;
            
            div.onclick = () => addToCart(m);
            resultsContainer.appendChild(div);
        });
    });

    function addToCart(medicine) {
        if(medicine.stock_quantity <= 0) {
            alert("Out of stock!");
            return;
        }

        const existing = cart.find(item => item.id == medicine.id);
        if(existing) {
            if(existing.quantity < medicine.stock_quantity) {
                existing.quantity++;
            } else {
                alert("Not enough stock available!");
            }
        } else {
            cart.push({
                id: medicine.id,
                name: medicine.name,
                price: parseFloat(medicine.sell_price),
                quantity: 1,
                maxStock: parseInt(medicine.stock_quantity)
            });
        }
        updateCartUI();
        searchInput.value = '';
        resultsContainer.innerHTML = '';
    }

    function updateCartUI() {
        cartTableBody.innerHTML = '';
        let total = 0;

        cart.forEach((item, index) => {
            total += item.price * item.quantity;
            
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td style="padding: 0.5rem 0;">${item.name}</td>
                <td style="text-align: center;">
                    <input type="number" min="1" max="${item.maxStock}" value="${item.quantity}" 
                        style="width: 50px; padding: 2px;"
                        onchange="updateQuantity(${index}, this.value)">
                </td>
                <td style="text-align: right;">৳${(item.price * item.quantity).toFixed(2)}</td>
                <td style="text-align: right;">
                    <button onclick="removeFromCart(${index})" style="background: none; border: none; color: var(--error-color); cursor: pointer;">&times;</button>
                </td>
            `;
            cartTableBody.appendChild(tr);
        });

        cartTotalEl.innerText = '৳' + total.toFixed(2);
        checkoutBtn.disabled = cart.length === 0;
    }

    window.updateQuantity = (index, value) => {
        value = parseInt(value);
        if(value > 0 && value <= cart[index].maxStock) {
            cart[index].quantity = value;
            updateCartUI();
        } else {
            alert("Invalid quantity or exceeds stock!");
            updateCartUI(); // Reset
        }
    };

    window.removeFromCart = (index) => {
        cart.splice(index, 1);
        updateCartUI();
    };

    checkoutBtn.onclick = () => {
        if(!confirm("Process sale?")) return;

        const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

        fetch('index.php?action=checkout', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ items: cart, total: total })
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                alert('Sale processed successfully!');
                cart = [];
                updateCartUI();
                window.location.reload(); // Refresh to update stocks
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Request failed');
        });
    };
</script>
