<?php

require_once 'config/database.php';
require_once 'classes/Bicycle.php';
require_once 'classes/Session.php';

Session::start();
Session::requireLogin();

$db = new Database();
$pdo = $db->connect();

$bicycle = new Bicycle($pdo);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => trim($_POST['name']),
        'type' => trim($_POST['type']),
        'price_per_day' => trim($_POST['price_per_day']),
        'status' => $_POST['status']
    ];

    if (empty($data['name']) || empty($data['type']) || empty($data['price_per_day'])) {
        $message = "All fields are required.";
    } else {
        $bicycle->create($data);
        header("Location: bicycles.php");
        exit;
    }
}

include 'includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h1 class="mb-4">Add Bicycle</h1>

        <?php if ($message): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Bicycle Name</label>
                <input type="text" name="name" class="form-control" placeholder="Example: Electric Bike">
            </div>

            <div class="mb-3">
                <label class="form-label">Type</label>
                <input type="text" name="type" class="form-control" placeholder="Example: E-Bike">
            </div>

            <div class="mb-3">
                <label class="form-label">Price Per Day</label>
                <input type="number" step="0.01" name="price_per_day" class="form-control" placeholder="Example: 25">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="available">Available</option>
                    <option value="reserved">Reserved</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Add Bicycle</button>
            <a href="bicycles.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>