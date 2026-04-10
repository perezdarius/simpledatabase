<?php 
require 'db.php';
include 'header.php'; 

$stmt = $pdo->query("SELECT * FROM customers ORDER BY id DESC");
$customers = $stmt->fetchAll();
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
            <h4 class="fw-bold mb-0">Customer Records</h4>
        </div>
        <a href="add_customer.php" class="btn btn-primary btn-sm">+ Add New Customer</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-info alert-dismissible fade show py-2" role="alert" style="font-size: 0.85rem;">
            <?= $_GET['msg'] == 'deleted' ? 'Customer record removed.' : 'Changes saved successfully.' ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Joined</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">No records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($customers as $c): ?>
                    <tr>
                        <td><span class="badge bg-light text-dark border">#<?= $c['id'] ?></span></td>
                        
                        <td class="fw-bold"><?= ucfirst(strtolower($c['first_name'])) ?></td>
                        
                        <td class="fw-bold"><?= ucfirst(strtolower($c['last_name'])) ?></td>
                        
                        <td><?= htmlspecialchars($c['email']) ?></td>
                        <td><?= $c['phone'] ?: '<span class="text-muted small">N/A</span>' ?></td>
                        <td>
                            <small class="text-truncate d-inline-block" style="max-width: 120px;">
                                <?= !empty($c['address']) ? ucwords(strtolower($c['address'])) : 'No address' ?>
                            </small>
                        </td>
                        <td>
                            <small class="fw-bold d-block"><?= date('M d, Y', strtotime($c['created_at'])) ?></small>
                            <small class="text-muted" style="font-size: 0.75rem;"><?= date('h:i A', strtotime($c['created_at'])) ?></small>
                        </td>
                        <td class="text-end">
                            <div class="action-btns">
                                <a href="edit_customer.php?id=<?= $c['id'] ?>" class="btn btn-outline-primary btn-sm" style="font-size: 0.7rem;">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <a href="delete_customer.php?id=<?= $c['id'] ?>" class="btn btn-outline-danger btn-sm" style="font-size: 0.7rem;" onclick="return confirm('Are you sure you want to delete this customer?')">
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