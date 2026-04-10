<?php 
require 'db.php';
include 'header.php'; 

$customers = $pdo->query("SELECT * FROM customers ORDER BY last_name ASC")->fetchAll();
$products = $pdo->query("SELECT * FROM products WHERE quantity > 0 ORDER BY product_name ASC")->fetchAll();
?>

<div class="container mt-5">
    <?php if (isset($_GET['error']) && $_GET['error'] == 'out_of_stock'): ?>
        <div class="alert alert-danger shadow-sm border-0 mb-4 mx-auto" style="max-width: 900px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Stock Error:</strong> One or more items exceed available stock. Please adjust your order.
        </div>
    <?php endif; ?>

    <div class="card p-4 mx-auto shadow-sm" style="max-width: 900px; border: 1px solid #f0f0f0; border-radius: 12px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0 text-primary">Create New Order</h4>
            <a href="view_orders.php" class="btn btn-light btn-sm border">View Orders</a>
        </div>

        <form action="process_order.php" method="POST" id="order-form">
            <div class="mb-4 row">
                <label class="col-sm-3 col-form-label fw-bold text-muted text-uppercase small">Customer</label>
                <div class="col-sm-9">
                    <select name="customer_name" class="form-select shadow-sm" required>
                        <option value="">-- Select Customer --</option>
                        <?php foreach($customers as $c): 
                            $fullName = ucwords(strtolower($c['first_name'] . ' ' . $c['last_name'])); 
                        ?>
                            <option value="<?= $fullName ?>"><?= $fullName ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <hr class="my-4">

            <div class="mb-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-secondary">Order Items</h6>
                <button type="button" class="btn btn-outline-primary btn-sm fw-bold" id="add-row">
                    <i class="bi bi-plus-lg"></i> + Add Product
                </button>
            </div>

            <div id="product-container">
                <div class="row g-2 mb-3 product-row align-items-end">
                    <div class="col-md-7">
                        <label class="small text-muted fw-bold">Product</label>
                        <select name="product_ids[]" class="form-select shadow-sm product-select" required>
                            <option value="" data-stock="0">-- Select Item --</option>
                            <?php foreach($products as $p): ?>
                                <option value="<?= $p['id'] ?>" data-stock="<?= $p['quantity'] ?>">
                                    <?= ucwords(strtolower($p['product_name'])) ?> 
                                    (₱<?= number_format($p['price'], 2) ?>) 
                                    — Stock: <?= $p['quantity'] ?> 
                                    | <?= htmlspecialchars($p['description'] ?? 'No description') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small text-muted fw-bold">Quantity</label>
                        <input type="number" name="quantities[]" class="form-control shadow-sm text-center qty-input" value="1" min="1" required>
                        <div class="invalid-feedback" style="font-size: 0.7rem;">Exceeds stock!</div>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger btn-sm w-100 remove-row">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 mt-5">
                <button type="submit" class="btn btn-primary py-2 fw-bold shadow-sm" id="submit-btn">
                    <i class="bi bi-check2-circle me-1"></i> Submit Order
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const container = document.getElementById('product-container');

    function validateStock(row) {
        const select = row.querySelector('.product-select');
        const input = row.querySelector('.qty-input');
        const selectedOption = select.options[select.selectedIndex];
        const stockAvailable = parseInt(selectedOption.getAttribute('data-stock')) || 0;
        const qtyRequested = parseInt(input.value) || 0;

        if (qtyRequested > stockAvailable && select.value !== "") {
            input.classList.add('is-invalid');
            return false;
        } else {
            input.classList.remove('is-invalid');
            return true;
        }
    }

    document.getElementById('add-row').addEventListener('click', function() {
        const rows = document.querySelectorAll('.product-row');
        const newRow = rows[0].cloneNode(true);
        const select = newRow.querySelector('select');
        const input = newRow.querySelector('input');
        
        select.value = "";
        input.value = "1";
        input.classList.remove('is-invalid');
        container.appendChild(newRow);
    });

    container.addEventListener('input', function(e) {
        if (e.target.classList.contains('qty-input') || e.target.classList.contains('product-select')) {
            validateStock(e.target.closest('.product-row'));
        }
    });

    container.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            const rows = document.querySelectorAll('.product-row');
            if (rows.length > 1) {
                e.target.closest('.product-row').remove();
            }
        }
    });

    document.getElementById('order-form').addEventListener('submit', function(e) {
        const rows = document.querySelectorAll('.product-row');
        let isValid = true;
        rows.forEach(row => {
            if (!validateStock(row)) isValid = false;
        });
        if (!isValid) {
            e.preventDefault();
            alert("Please fix the quantities. Some items exceed available stock.");
        }
    });
</script>

<?php include 'footer.php'; ?>