<?php 
require 'db.php';
include 'header.php'; 

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first   = trim($_POST['first_name']);
    $last    = trim($_POST['last_name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $is_gmail = str_ends_with(strtolower($email), '@gmail.com');

    if (!empty($first) && !empty($last) && $is_gmail && preg_match('/^09\d{9}$/', $phone)) {
        try {
            $sql = "INSERT INTO customers (first_name, last_name, email, phone, address) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([$first, $last, $email, $phone, $address])) {
                $message = "<div class='alert alert-success py-2 border-0 shadow-sm small'><i class='bi bi-check-circle-fill me-2'></i>Customer saved successfully!</div>";
            }
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger py-2 border-0 shadow-sm small'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning py-2 border-0 shadow-sm small'>Please correct the highlighted errors below.</div>";
    }
}
?>

<style>
    .card-custom {
        border: 1px solid #f0f0f0;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        max-width: 550px; 
        margin: 2rem auto;
        background: #fff;
    }
    .form-label { font-size: 0.85rem; color: #555; }
    .invalid-feedback { display: none; font-size: 0.75rem; }
</style>

<div class="card card-custom p-4">
    <div class="text-center mb-4">
        <h4 class="fw-bold mb-1">Add New Customer</h4>
    </div>
    
    <div id="alert-container"><?php echo $message; ?></div>

    <form method="POST" id="customerForm" novalidate>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name" id="first_name" class="form-control shadow-sm" placeholder="First Name" required>
                <div class="invalid-feedback">First name is required.</div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Last Name <span class="text-danger">*</span></label>
                <input type="text" name="last_name" id="last_name" class="form-control shadow-sm" placeholder="Last Name" required>
                <div class="invalid-feedback">Last name is required.</div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
            <input type="email" name="email" id="email" class="form-control shadow-sm" placeholder="example@gmail.com" required>
            <div class="invalid-feedback">Please provide a valid @gmail.com address.</div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
            <input type="text" name="phone" id="phone" class="form-control shadow-sm" placeholder="09123456789" required>
            <div class="invalid-feedback">Must be 11 digits starting with 09.</div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Home Address <span class="text-danger">*</span></label>
            <textarea name="address" id="address" class="form-control shadow-sm" rows="2" placeholder="Complete Address" required></textarea>
            <div class="invalid-feedback">Address cannot be blank.</div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary py-2 fw-bold">Save Customer Record</button>
            <div class="d-flex justify-content-between mt-2">
                <a href="index.php" class="btn btn-light btn-sm border">Cancel</a>
                <a href="view_customers.php" class="text-decoration-none small fw-bold">View Records</a>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('customerForm').addEventListener('submit', function(event) {
    let isValid = true;
    
    
    const firstName = document.getElementById('first_name');
    const lastName = document.getElementById('last_name');
    const email = document.getElementById('email');
    const phone = document.getElementById('phone');
    const address = document.getElementById('address');

   
    if (firstName.value.trim() === "") {
        showError(firstName);
        isValid = false;
    } else { showSuccess(firstName); }

    if (lastName.value.trim() === "") {
        showError(lastName);
        isValid = false;
    } else { showSuccess(lastName); }

   
    const gmailPattern = /^[a-z0-9](\.?[a-z0-9]){2,}@gmail\.com$/i;
    if (!gmailPattern.test(email.value.trim())) {
        showError(email);
        isValid = false;
    } else { showSuccess(email); }

  
    const phonePattern = /^09\d{9}$/;
    if (!phonePattern.test(phone.value.trim())) {
        showError(phone);
        isValid = false;
    } else { showSuccess(phone); }

   
    if (address.value.trim() === "") {
        showError(address);
        isValid = false;
    } else { showSuccess(address); }

    
    if (!isValid) {
        event.preventDefault();
        event.stopPropagation();
    } else {
       
        if (!confirm("Confirm saving this customer record?")) {
            event.preventDefault();
        }
    }
});

function showError(element) {
    element.classList.add('is-invalid');
    element.classList.remove('is-valid');
   
    const feedback = element.nextElementSibling;
    if (feedback && feedback.classList.contains('invalid-feedback')) {
        feedback.style.display = 'block';
    }
}

function showSuccess(element) {
    element.classList.remove('is-invalid');
    element.classList.add('is-valid');
    const feedback = element.nextElementSibling;
    if (feedback && feedback.classList.contains('invalid-feedback')) {
        feedback.style.display = 'none';
    }
}


setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) {
        alert.style.opacity = "0";
        setTimeout(() => alert.remove(), 500);
    }
}, 4000);
</script>

<?php include 'footer.php'; ?>