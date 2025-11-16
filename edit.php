<?php
// edit.php - Edit existing client
include 'config.php';

$id = "";
$name = "";
$email = "";
$phone = "";
$address = "";

$errorMessage = "";
$successMessage = "";

// =======================
// GET: Load client data
// =======================
if ($_SERVER['REQUEST_METHOD'] == 'GET') {

    if (!isset($_GET["id"])) {
        header("Location: index.php");
        exit;
    }

    $id = $_GET["id"];

    // Fetch client
    $sql = "SELECT * FROM clients WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        header("Location: index.php");
        exit;
    }

    // Fill form
    $name = $row["name"];
    $email = $row["email"];
    $phone = $row["phone"];
    $address = $row["address"];
}

// =======================
// POST: Update client
// =======================
else {

    $id = $_POST["id"];
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);

    do {
        // Fix: add missing OR operators
        if (empty($id) || empty($name) || empty($email) || empty($phone) || empty($address)) {
            $errorMessage = "All fields are required.";
            break;
        }

        // Update query
        $sql = "UPDATE clients SET name=?, email=?, phone=?, address=? WHERE id=?";
        $stmt = $connection->prepare($sql);

        if (!$stmt) {
            $errorMessage = "Prepare failed: " . $connection->error;
            break;
        }

        $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);
        $result = $stmt->execute();

        if (!$result) {
            $errorMessage = "Update failed: " . $stmt->error;
            break;
        }

        $successMessage = "Client updated successfully!";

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
    <title>Edit Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }
        .container { margin-top: 50px; max-width: 700px; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="mb-4">Edit Client</h2>

    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            <strong><?= $errorMessage ?></strong>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $id ?>">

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

        <?php if (!empty($successMessage)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <strong><?= $successMessage ?></strong>
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <button class="btn btn-primary px-4" type="submit">Save</button>
        <a href="index.php" class="btn btn-outline-secondary px-4">Cancel</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $connection->close(); ?>
