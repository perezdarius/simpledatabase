<?php 
require 'db.php';
include 'header.php'; 

$message = "";
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: view_product.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: view_product.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = ucwords(strtolower($_POST['product_name'])); 
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    if (!empty($name) && !empty($price)) {
        $sql = "UPDATE products SET product_name = ?, description = ?, category = ?, price = ?, quantity = ? WHERE id = ?";
        $updateStmt = $pdo->prepare($sql);
        
        if ($updateStmt->execute([$name, $description, $category, $price, $quantity, $id])) {
            $message = "<div class='alert alert-success'><i class='bi bi-check-circle-fill me-2'></i>Product updated successfully!</div>";
            $product['product_name'] = $name;
            $product['description'] = $description;
            $product['category'] = $category;
            $product['price'] = $price;
            $product['quantity'] = $quantity;
        } else {
            $message = "<div class='alert alert-danger'>Error updating product.</div>";
        }
    }
}
?>

<style>
    .card-custom {
        border: 1px solid #f0f0f0;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        max-width: 550px;
        margin: 2rem auto;
        background-color: #fff;
    }
</style>

<div class="card card-custom p-4">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Product</h4>
        <p class="text-muted small">Modify the details of the product below.</p>
    </div>
    
    <?php echo $message; ?>

    <form method="POST">
        <div class="row">
            <div class="col-12 mb-3">
                <label class="form-label small fw-bold">Product Name</label>
                <input type="text" name="product_name" class="form-control" 
                       value="<?= htmlspecialchars($product['product_name']) ?>" required>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-bold">Category</label>
                <select name="category" class="form-select" required>
                    <option value="Beverages" <?= $product['category'] == 'Beverages' ? 'selected' : '' ?>>Beverages</option>
                    <option value="Pastries" <?= $product['category'] == 'Pastries' ? 'selected' : '' ?>>Pastries</option>
                    <option value="Snacks" <?= $product['category'] == 'Snacks' ? 'selected' : '' ?>>Snacks</option>
                    <option value="Others" <?= $product['category'] == 'Others' ? 'selected' : '' ?>>Others</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label small fw-bold">Quantity (Stock)</label>
                <input type="number" name="quantity" class="form-control" 
                       value="<?= $product['quantity'] ?>" min="0" required>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label small fw-bold">Price (₱)</label>
                <div class="input-group">
                    <span class="input-group-text">₱</span>
                    <input type="number" step="0.01" name="price" class="form-control" 
                           value="<?= $product['price'] ?>" required>
                </div>
            </div>

            <div class="col-12 mb-4">
                <label class="form-label small fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary py-2 fw-bold">Update Product</button>
            <div class="d-flex justify-content-between mt-2">
                <a href="view_product.php" class="small text-decoration-none text-muted">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>