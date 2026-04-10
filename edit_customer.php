<?php 
require 'db.php';
include 'header.php'; 

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: view_customers.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$id]);
$customer = $stmt->fetch();

if (!$customer) {
    echo "<div class='alert alert-danger'>Customer not found!</div>";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $address    = $_POST['address'];

    $updateStmt = $pdo->prepare("UPDATE customers SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
    
    if ($updateStmt->execute([$first_name, $last_name, $email, $phone, $address, $id])) {
        echo "<script>alert('Customer updated successfully!'); window.location='view_customers.php';</script>";
    }
}
?>

<div class="container mt-4">
    <div class="card card-custom p-4 mx-auto" style="max-width: 600px;">
        <div class="mb-4">
            <h4 class="fw-bold mb-0">Edit Customer</h4>
            <small class="text-muted">Modify information for Customer #<?= $customer['id'] ?></small>
        </div>

        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">First Name</label>
                    <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($customer['first_name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Last Name</label>
                    <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($customer['last_name']) ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($customer['email']) ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($customer['phone']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Home Address</label>
                    <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($customer['address']) ?></textarea>
                </div>
                <div class="col-12 mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Save Changes</button>
                    <a href="view_customers.php" class="btn btn-light border flex-grow-1">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>