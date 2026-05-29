<?php

require_once 'config/database.php';
require_once 'classes/Reservation.php';
require_once 'classes/Session.php';

Session::start();
Session::requireLogin();

$db = new Database();
$pdo = $db->connect();

$reservation = new Reservation($pdo);
$reservations = $reservation->getByUser($_SESSION['user_id']);

include 'includes/header.php';

?>

<h1 class="mb-4">My Reservations</h1>

<?php if (count($reservations) > 0): ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Bicycle</th>
                        <th>Type</th>
                        <th>Price Per Day</th>
                        <th>Reservation Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($reservations as $reservationItem): ?>
                        <tr>
                            <td><?= htmlspecialchars($reservationItem['bicycle_name']) ?></td>
                            <td><?= htmlspecialchars($reservationItem['type']) ?></td>
                            <td>€<?= htmlspecialchars($reservationItem['price_per_day']) ?></td>
                            <td><?= htmlspecialchars($reservationItem['reservation_date']) ?></td>
                            <td>
                                <a 
                                    href="cancel-reservation.php?id=<?= $reservationItem['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to cancel this reservation?')"
                                >
                                    Cancel
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php else: ?>

    <div class="alert alert-info">
        You do not have any reservations yet.
    </div>

<?php endif; ?>

<a href="bicycles.php" class="btn btn-success mt-4">View Bicycles</a>
<a href="dashboard.php" class="btn btn-secondary mt-4">Back to Dashboard</a>

<?php include 'includes/footer.php'; ?>