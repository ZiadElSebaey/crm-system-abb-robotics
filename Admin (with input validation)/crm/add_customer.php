<?php
include "session.php";
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $company = $_POST['company'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Insert customer
    $stmt = $conn->prepare("INSERT INTO customers (name, company, email, phone, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $company, $email, $phone, $address);
    $stmt->execute();
    $customer_id = $stmt->insert_id;
    $stmt->close();

    // Auto-create a lead with "New" status
    $stmt_lead = $conn->prepare("INSERT INTO leads (customer_id, status) VALUES (?, 'New')");
    $stmt_lead->bind_param("i", $customer_id);
    $stmt_lead->execute();
    $stmt_lead->close();

    header("Location: customer.php?success=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Customer - ABB Robotics</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .invalid-feedback {
            display: none;
        }
        input:invalid, textarea:invalid {
            border-color: #dc3545;
        }
        input:invalid ~ .invalid-feedback,
        textarea:invalid ~ .invalid-feedback {
            display: block;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center">Add New Customer</h2>
    <form method="POST" class="w-50 mx-auto p-4 border bg-white rounded shadow-sm needs-validation" novalidate>
        <div class="mb-3">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required pattern="^[A-Za-z\s]+$"
                oninvalid="this.setCustomValidity('Please enter a valid name using letters only.')"
                oninput="this.setCustomValidity('')">
            <div class="invalid-feedback">Please enter a valid name using letters only.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Company</label>
            <input type="text" name="company" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" required
                oninvalid="this.setCustomValidity('Please enter a valid email address.')"
                oninput="this.setCustomValidity('')">
            <div class="invalid-feedback">Please enter a valid email address.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control"
                pattern="^[0-9+\-\s\(\)]*$"
                oninvalid="this.setCustomValidity('Phone can only contain numbers, +, -, and brackets.')"
                oninput="this.setCustomValidity('')">
            <div class="invalid-feedback">Phone can only contain numbers, +, -, and brackets.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2"></textarea>
        </div>

        <button type="submit" class="btn btn-success w-100">Add Customer</button>
    </form>
</div>

<script>
// Bootstrap form validation
(function () {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
