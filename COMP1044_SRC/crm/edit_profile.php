<?php
include "session.php";
include "db.php";

$user_id = $_SESSION['user_id'];
$error = "";
$success = "";

// Fetch current user data
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_name = trim($_POST['name']);
    $new_email = trim($_POST['email']);
    $new_password = trim($_POST['password']);

    // Validation
    if (!preg_match("/^[A-Za-z0-9\s]+$/", $new_name)) {
        $error = "Name can only contain letters, numbers, and spaces.";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        if (!empty($new_password)) {
            if (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/", $new_password)) {
                $error = "Password must be at least 8 characters and include uppercase, lowercase, and a number.";
            } else {
                // Update with new password
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
                $stmt->bind_param("sssi", $new_name, $new_email, $hashed, $user_id);
            }
        } else {
            // Update without changing password
            $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
            $stmt->bind_param("ssi", $new_name, $new_email, $user_id);
        }

        if (empty($error)) {
            if ($stmt->execute()) {
                $success = "Profile updated successfully.";
                $name = $new_name;
                $email = $new_email;
            } else {
                $error = "Error updating profile: " . $conn->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Profile - ABB Robotics</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .invalid-feedback {
            display: none;
        }
        input:invalid {
            border-color: black;
        }
        input:invalid ~ .invalid-feedback {
            display: block;
        }
    </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">ABB Robotics</a>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center">Edit Your Profile</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php elseif ($success): ?>
        <div class="alert alert-success text-center"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm bg-white mx-auto needs-validation" style="max-width: 500px;" novalidate>
        <!-- Full Name -->
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($name); ?>" class="form-control" required
                    pattern="^[A-Za-z0-9\s]+$"
                    oninvalid="this.setCustomValidity('Name can only contain letters, numbers, and spaces.')"
                    oninput="this.setCustomValidity('')">
            <div class="invalid-feedback">Name can only contain letters, numbers, and spaces.</div>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email); ?>" class="form-control" required
                    oninvalid="this.setCustomValidity('Enter a valid email address.')"
                    oninput="this.setCustomValidity('')">
            <div class="invalid-feedback">Enter a valid email address.</div>
        </div>

        <!-- New Password (optional) -->
        <div class="mb-3">
            <label class="form-label">New Password (optional)</label>
            <input type="password" name="password" class="form-control"
                    pattern="^(|(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,})$"
                    oninvalid="this.setCustomValidity('Password must be at least 8 characters with uppercase, lowercase, and number if you want to change it.')"
                    oninput="this.setCustomValidity('')"
                    placeholder="Leave blank to keep current password">
            <div class="invalid-feedback">Password must be at least 8 characters with uppercase, lowercase, and number.</div>
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary w-100">Update Profile</button>
        <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Back to Dashboard</a>
    </form>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
