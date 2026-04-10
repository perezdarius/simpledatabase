<?php 
require 'db.php';
include 'header.php'; 

$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC, customer_name ASC")->fetchAll();

$last_customer = "";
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
    .group-indicator {
        color: #ccc;
        margin-right: 10px;
        font-weight: normal;
    }
    .new-group {
        border-top: 2px solid #f0f0f0 !important;
    }
</style>

<div class="card card-custom p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Ordered Items</h4>
        </div>
        <a href="create_order.php" class="btn btn-primary btn-sm">+ Add New Order</a>
    </div>

    <?php if (isset($_GET['status']) || isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show py-2 border-0 shadow-sm" role="alert" style="font-size: 0.85rem; background-color: #d1e7dd; color: #0f5132; border-radius: 8px;">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php 
                if(isset($_GET['status']) && $_GET['status'] == 'paid_success') echo "Payment recorded successfully!";
                else if(isset($_GET['msg']) && $_GET['msg'] == 'updated') echo "Order details updated successfully!";
                else if(isset($_GET['msg']) && $_GET['msg'] == 'deleted') echo "Order has been removed.";
                else echo "Action completed successfully.";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th> 
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Status</th> 
                    <th>Order Date</th> 
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">No orders found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($orders as $o): 
                        $is_new_customer = ($o['customer_name'] !== $last_customer);
                    ?>
                    <tr class="<?= $is_new_customer ? 'new-group' : '' ?>">
                        <td><span class="badge bg-light text-dark border">#<?= $o['id'] ?></span></td>
                        
                        <td class="fw-bold">
                            <?php if ($is_new_customer): ?>
                                <?= htmlspecialchars($o['customer_name']) ?>
                                <?php $last_customer = $o['customer_name']; ?>
                            <?php else: ?>
                                <span class="group-indicator">↳</span>
                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($o['product_name']) ?></td>
                        <td><?= $o['quantity'] ?></td>
                        <td class="fw-bold text-success">₱<?= number_format($o['subtotal'], 2) ?></td>
                        
                        <td>
                            <?php if($o['status'] == 'Pending'): ?>
                                <a href="add_payment.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-warning text-dark fw-bold shadow-sm" style="font-size: 0.65rem;">
                                    <i class="bi bi-cash-stack"></i> Pending
                                </a>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-success text-white border border-success px-3" style="font-size: 0.7rem;">
                                   <i class="bi bi-check-all"></i> Paid
                                </span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <small class="fw-bold d-block"><?= date('M d, Y', strtotime($o['created_at'])) ?></small>
                            <small class="text-muted" style="font-size: 0.75rem;">
                                <?= date('h:i A', strtotime($o['created_at'])) ?>
                            </small>
                        </td>

                        <td class="text-end">
                            <div class="action-btns">
                                <a href="edit_order.php?id=<?= $o['id'] ?>" class="btn btn-outline-primary btn-sm" style="font-size: 0.7rem;">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="delete_orders.php?id=<?= $o['id'] ?>" class="btn btn-outline-danger btn-sm" style="font-size: 0.7rem;" onclick="return confirm('Are you sure you want to delete this order?')">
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

<script>
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 3000);
</script>

<?php include 'footer.php'; ?>