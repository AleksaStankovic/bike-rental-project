<?php

require_once 'config/database.php';
require_once 'classes/Bicycle.php';
require_once 'classes/Session.php';

Session::start();
Session::requireLogin();

$db = new Database();
$pdo = $db->connect();

$bicycle = new Bicycle($pdo);
$bicycles = $bicycle->read();

include 'includes/header.php';
?>

<div class="container mt-5">
    <h1 class="mb-4">Available Bicycles</h1>

    <?php if (Session::isAdmin()): ?>
        <a href="add-bicycle.php" class="btn btn-success mb-4">
            Add New Bicycle
        </a>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($bicycles as $bike): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h4><?= htmlspecialchars($bike['name']) ?></h4>

                        <p>
                            <strong>Type:</strong>
                            <?= htmlspecialchars($bike['type']) ?>
                        </p>

                        <p>
                            <strong>Price per day:</strong>
                            €<?= htmlspecialchars($bike['price_per_day']) ?>
                        </p>

                        <?php if ($bike['status'] === 'available'): ?>
                            <span class="badge bg-success">available</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">reserved</span>
                        <?php endif; ?>

                        <div class="mt-3">
                            <?php if (!Session::isAdmin()): ?>
                                <?php if ($bike['status'] === 'available'): ?>
                                    <a
                                        href="reserve-bicycle.php?id=<?= $bike['id'] ?>"
                                        class="btn btn-success btn-sm"
                                    >
                                        Reserve
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled>
                                        Reserved
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if (Session::isAdmin()): ?>
                                <a
                                    href="edit-bicycle.php?id=<?= $bike['id'] ?>"
                                    class="btn btn-primary btn-sm"
                                >
                                    Edit
                                </a>

                                <a
                                    href="delete-bicycle.php?id=<?= $bike['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this bicycle?')"
                                >
                                    Delete
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>