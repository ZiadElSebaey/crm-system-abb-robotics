<?php
include "db.php";

$errorMessage = "";
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Validate password format
    if (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/", $password)) {
        // Do nothing; frontend handles error message
    }
    // Validate name format (letters, numbers, and spaces only)
    elseif (!preg_match("/^[A-Za-z0-9\s]+$/", $name)) {
        // Do nothing; frontend handles error message
    } else {
        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errorMessage = "This email is already registered. Please use another.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

            if ($stmt->execute()) {
                $successMessage = "Registration successful! <a href='login.php'>Login here</a>";
            } else {
                $errorMessage = "Error: " . $conn->error;
            }
            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - ABB Robotics</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .invalid-feedback {
            display: none;
        }
        input:invalid, select:invalid {
            border-color: rgb(0, 0, 0);
        }
        input:invalid ~ .invalid-feedback,
        select:invalid ~ .invalid-feedback {
            display: block;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">ABB Robotics</a>
        <div><a href="login.php" class="btn btn-light">Login</a></div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="text-center mb-3">Register</h3>

                    <?php if (!empty($successMessage)) : ?>
                        <div class="alert alert-success text-center"><?= $successMessage ?></div>
                    <?php elseif (!empty($errorMessage)) : ?>
                        <div class="alert alert-danger text-center"><?= $errorMessage ?></div>
                    <?php endif; ?>

                    <form method="POST" class="needs-validation" novalidate>
                        <!-- Full Name Field -->
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                    pattern="^[A-Za-z0-9\s]+$"
                                    oninvalid="this.setCustomValidity('Please enter a valid name (letters, numbers, and spaces allowed).')"
                                    oninput="this.setCustomValidity('')">
                            <div class="invalid-feedback">Please enter a valid name (letters, numbers, and spaces allowed).</div>
                        </div>

                        <!-- Email Field -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                    oninvalid="this.setCustomValidity('Enter a valid email address')"
                                    oninput="this.setCustomValidity('')">
                            <div class="invalid-feedback">Enter a valid email address.</div>
                        </div>

                        <!-- Password Field -->
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control"
                                    pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}"
                                    oninvalid="this.setCustomValidity('Password must be at least 8 characters with uppercase, lowercase, and number')"
                                    oninput="this.setCustomValidity('')">
                            <div class="invalid-feedback">Password must be at least 8 characters with uppercase, lowercase, and number.</div>
                        </div>

                        <!-- Role Dropdown -->
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="">Select Role</option>
                                <option value="Admin">Admin</option>
                                <option value="Sales">Sales Representative</option>
                            </select>
                            <div class="invalid-feedback">Please select a role.</div>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn btn-success w-100">Register</button>
                    </form>

                    <p class="mt-3 text-center">
                        Already have an account? <a href="login.php">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Form Validation Script -->
<script>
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
