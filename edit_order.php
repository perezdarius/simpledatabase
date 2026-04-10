<?php
require 'db.php';
include 'header.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: view_orders.php"); exit(); }

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

$products = $pdo->query("SELECT * FROM products ORDER BY product_name ASC")->fetchAll();
$customers = $pdo->query("SELECT * FROM customers ORDER BY last_name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = $_POST['customer_name'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    $p_stmt = $pdo->prepare("SELECT product_name, price FROM products WHERE id = ?");
    $p_stmt->execute([$product_id]);
    $prod = $p_stmt->fetch();
    
    $product_name = $prod['product_name'];
    $subtotal = $prod['price'] * $quantity;

    $update = $pdo->prepare("UPDATE orders SET customer_name = ?, product_name = ?, quantity = ?, subtotal = ?, status = ? WHERE id = ?");
    
    if ($update->execute([$customer_name, $product_name, $quantity, $subtotal, $status, $id])) {
        echo "<script>alert('Orders updated successfully!'); window.location='view_orders.php';</script>";
    }
}
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-7 mx-auto">
            <div class="card card-custom p-4 shadow-sm">
                <div class="mb-4">
                    <h4 class="fw-bold mb-0">Edit Order #<?= $order['id'] ?></h4>
                    <small class="text-muted">Update customer requirements or order status.</small>
                </div>

                <form method="POST">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Customer</label>
                            <select name="customer_name" class="form-select" required>
                                <?php foreach ($customers as $c): 
                                    $name = $c['first_name'] . ' ' . $c['last_name']; ?>
                                    <option value="<?= $name ?>" <?= ($order['customer_name'] == $name) ? 'selected' : '' ?>>
                                        <?= $name ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Product</label>
                            <select name="product_id" class="form-select" required>
                                <?php foreach ($products as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= ($order['product_name'] == $p['product_name']) ? 'selected' : '' ?>>
                                        <?= $p['product_name'] ?> (₱<?= number_format($p['price'], 2) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Quantity</label>
                            <input type="number" name="quantity" class="form-control" value="<?= $order['quantity'] ?>" min="1" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Status</label>
                            <select name="status" class="form-select">
                                <option value="Pending" <?= ($order['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                                <option value="Paid" <?= ($order['status'] == 'Paid') ? 'selected' : '' ?>>Paid</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="view_orders.php" class="btn btn-light btn-sm px-4 border">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-sm px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>