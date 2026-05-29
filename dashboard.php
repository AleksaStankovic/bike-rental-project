<?php

require_once 'classes/Session.php';

Session::start();
Session::requireLogin();

include 'includes/header.php';

?>

<div class="card shadow-sm">
    <div class="card-body">
        <h1 class="card-title">Dashboard</h1>

        <p class="lead">
            Welcome, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>!
        </p>

        <p>Your role: <span class="badge bg-primary"><?= htmlspecialchars($_SESSION['role']) ?></span></p>

        <div class="mt-4">
            <a href="bicycles.php" class="btn btn-success">View Bicycles</a>
            <a href="my-reservations.php" class="btn btn-outline-primary">My Reservations</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>