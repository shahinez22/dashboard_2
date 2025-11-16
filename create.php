<?php
// create.php - Create new client
include 'config.php';

$name = "";
$email = "";
$phone = "";
$address = "";

$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);
    
    do {
        // Fix: Add missing OR operators
        if (empty($name) || empty($email) || empty($phone) || empty($address)) {
            $errorMessage = "All fields are required.";
            break;
        }
        
        // Insert new client
        $sql = "INSERT INTO clients (name, email, phone, address) VALUES (?, ?, ?, ?)";
        $stmt = $connection->prepare($sql);
        if (!$stmt) {
            $errorMessage = "Prepare failed: " . $connection->error;
            break;
        }

        $stmt->bind_param("ssss", $name, $email, $phone, $address);
        $result = $stmt->execute();
        
        if (!$result) {
            $errorMessage = "Insert failed: " . $stmt->error;
            break;
        }

        // Success
        $successMessage = "Client added successfully!";
        
        // Redirect
        header("Location: index.php");
        exit;
        
    } while (false);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }
        .container { margin-top: 50px; max-width: 700px; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="mb-4">Add New Client</h2>

    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            <strong><?= $errorMessage ?></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input value="<?= htmlspecialchars($name) ?>" type="text" class="form-control" name="name">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input value="<?= htmlspecialchars($email) ?>" type="email" class="form-control" name="email">
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input value="<?= htmlspecialchars($phone) ?>" type="text" class="form-control" name="phone">
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <input value="<?= htmlspecialchars($address) ?>" type="text" class="form-control" name="address">
        </div>

        <div class="mt-3">
            <button class="btn btn-primary px-4" type="submit">Submit</button>
            <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $connection->close(); ?>
