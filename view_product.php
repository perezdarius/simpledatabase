<?php 
require 'db.php';
include 'header.php'; 

$stmt = $pdo->query("SELECT * FROM products ORDER BY product_name ASC");
$products = $stmt->fetchAll();
?>

<style>
    .card-custom {
        border: 1px solid #f0f0f0;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        background-color: #fff;
    }
    .table thead {
        background-color: #f8f9fa;
    }
    .table th {
        border-bottom: 1px solid #eee;
        font-size: 0.85rem;
        text-transform: uppercase;
        color: #666;
    }
    .table td {
        vertical-align: middle;
        font-size: 0.9rem;
        border-bottom: 1px solid #f9f9f9;
    }
    .action-btns a {
        margin-left: 4px;
    }
</style>

<div class="card card-custom p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Product Menu</h4>
        </div>
        <a href="add_product.php" class="btn btn-primary btn-sm">+ Add New Product</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-info alert-dismissible fade show py-2" role="alert" style="font-size: 0.85rem;">
            <?php 
                if($_GET['msg'] == 'deleted') echo "Product removed successfully.";
                elseif($_GET['msg'] == 'error') echo "Action failed. Please try again.";
                else echo "Record updated successfully.";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Product Name</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Added On</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">No records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><span class="badge bg-light text-dark border">#<?= $p['id'] ?></span></td>
                        
                        <td class="fw-bold"><?= ucwords(strtolower(htmlspecialchars($p['product_name']))) ?></td>
                        
                        <td>
                            <small class="text-muted">
                                <?= $p['description'] ? ucfirst(strtolower(htmlspecialchars($p['description']))) : 'No description' ?>
                            </small>
                        </td>
                        
                        <td>
                            <span class="badge bg-info-subtle text-info border border-info-subtle px-2" style="font-size: 0.75rem;">
                                <?= htmlspecialchars($p['category']) ?>
                            </span>
                        </td>
                        
                        <td class="fw-bold text-success">₱<?= number_format($p['price'], 2) ?></td>
                        
                        <td>
                            <span class="<?= ($p['quantity'] <= 5) ? 'badge bg-danger-subtle text-danger' : 'badge bg-light text-dark border' ?> px-2">
                                <?= $p['quantity'] ?>
                            </span>
                        </td>

                        <td>
                            <small class="fw-bold d-block"><?= date('M d, Y', strtotime($p['created_at'])) ?></small>
                            <small class="text-muted" style="font-size: 0.75rem;"><?= date('h:i A', strtotime($p['created_at'])) ?></small>
                        </td>

                        <td class="text-end">
                            <div class="action-btns">
                                <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-outline-primary btn-sm" style="font-size: 0.7rem;">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="delete_product.php?id=<?= $p['id'] ?>" class="btn btn-outline-danger btn-sm" style="font-size: 0.7rem;" onclick="return confirm('Delete this product from the menu?')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>