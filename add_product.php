<?php 
require 'db.php';
include 'header.php'; 

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = ucwords(strtolower($_POST['product_name'])); 
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity']; 

    if (!empty($name) && !empty($price)) {
        $sql = "INSERT INTO products (product_name, description, category, price, quantity) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$name, $description, $category, $price, $quantity])) {
            $message = "<div class='alert alert-success'><i class='bi bi-check-circle-fill me-2'></i>Product added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error adding product.</div>";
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
        <h4 class="fw-bold mb-1">Add New Product</h4>
        <p class="text-muted small">Enter the details below to add an item to your menu.</p>
    </div>
    
    <?php echo $message; ?>

    <form method="POST">
        <div class="row">
            <div class="col-12 mb-3">
                <label class="form-label small fw-bold">Product Name</label>
                <input type="text" name="product_name" class="form-control" placeholder="e.g. Brewed Coffee" required>
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-bold">Category</label>
                <select name="category" class="form-select" required>
                    <option value="" selected disabled>Select Category</option>
                    <option value="Beverages">Beverages</option>
                    <option value="Pastries">Pastries</option>
                    <option value="Snacks">Snacks</option>
                    <option value="Others">Others</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label small fw-bold">Quantity (Stock)</label>
                <input type="number" name="quantity" class="form-control" placeholder="0" min="0" required>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label small fw-bold">Price (₱)</label>
                <div class="input-group">
                    <span class="input-group-text">₱</span>
                    <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                </div>
            </div>

            <div class="col-12 mb-4">
                <label class="form-label small fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Describe the product..."></textarea>
            </div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary py-2 fw-bold">Save Product</button>
            <div class="d-flex justify-content-between mt-2">
                <a href="index.php" class="small text-decoration-none text-muted">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
                <a href="view_product.php" class="small text-decoration-none fw-bold">
                    View Product List <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>