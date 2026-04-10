<?php 
require 'db.php';
include 'header.php'; 

$order_id = $_GET['id'] ?? null;

if (!$order_id) {
    header("Location: view_orders.php");
    exit;
}


$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "<div class='alert alert-danger'>Order not found.</div>";
    exit;
}
?>

<div class="card card-custom p-4 mx-auto" style="max-width: 500px;">
    <div class="mb-4">
        <h4 class="fw-bold mb-0 text-primary">Process Payment</h4>
        <small class="text-muted">Recording payment for Order #<?= $order['id'] ?></small>
    </div>

    <div class="bg-light p-3 rounded-3 mb-4 border">
        <div class="d-flex justify-content-between mb-1">
            <span>Customer:</span>
            <span class="fw-bold"><?= htmlspecialchars($order['customer_name']) ?></span>
        </div>
        <div class="d-flex justify-content-between mb-1">
            <span>Product:</span>
            <span class="fw-bold"><?= htmlspecialchars($order['product_name']) ?></span>
        </div>
        <hr>
        <div class="d-flex justify-content-between">
            <span class="fs-5">Total Amount:</span>
            <span class="fs-5 fw-bold text-success">₱<?= number_format($order['subtotal'], 2) ?></span>
        </div>
    </div>

    <form action="process_payment.php" method="POST">
        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
        
        <div class="mb-3">
            <label class="form-label fw-bold">Payment Method</label>
            <select name="payment_method" class="form-select" required>
                <option value="Cash">Cash</option>
                <option value="GCash">GCash</option>
                <option value="Bank Transfer">Bank Transfer</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Amount Tendered</label>
            <div class="input-group">
                <span class="input-group-text">₱</span>
                <input type="number" name="amount" class="form-control form-control-lg" 
                       step="0.01" value="<?= $order['subtotal'] ?>" required>
            </div>
            <small class="text-muted">Enter the amount received from the customer.</small>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success py-2 fw-bold">Confirm Payment</button>
            <a href="view_orders.php" class="btn btn-light border">Cancel</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>