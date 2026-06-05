<?php
include "session.php";
include "db.php";

if (!isset($_GET['id'])) {
    header("Location: interaction.php");
    exit();
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Fetch interaction
$stmt = $conn->prepare("SELECT * FROM interactions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$interaction = $result->fetch_assoc();
$stmt->close();

// Check permission
if (!$interaction || ($user_role != "Admin" && $interaction['user_id'] != $user_id)) {
    header("Location: interaction.php");
    exit();
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['interaction_type'];
    $date = $_POST['interaction_date'];
    $notes = $_POST['notes'];

    $stmt = $conn->prepare("UPDATE interactions SET interaction_type = ?, interaction_date = ?, notes = ? WHERE id = ?");
    $stmt->bind_param("sssi", $type, $date, $notes, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: interaction.php?updated=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Interaction - ABB Robotics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center mb-4">Edit Interaction</h2>
    <form method="POST" class="w-50 mx-auto p-4 border rounded bg-white shadow-sm">
        <div class="mb-3">
            <label class="form-label">Interaction Type</label>
            <select name="interaction_type" class="form-select" required>
                <option value="Call" <?= $interaction['interaction_type'] == 'Call' ? 'selected' : '' ?>>Call</option>
                <option value="Meeting" <?= $interaction['interaction_type'] == 'Meeting' ? 'selected' : '' ?>>Meeting</option>
                <option value="Email" <?= $interaction['interaction_type'] == 'Email' ? 'selected' : '' ?>>Email</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Interaction Date</label>
            <input type="date" name="interaction_date" class="form-control" value="<?= $interaction['interaction_date']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="4" required><?= htmlspecialchars($interaction['notes']); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-100">Update Interaction</button>
    </form>
</div>
</body>
</html>
