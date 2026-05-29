<?php

require_once 'config/database.php';
require_once 'classes/Reservation.php';
require_once 'classes/Bicycle.php';
require_once 'classes/Session.php';

Session::start();
Session::requireLogin();

if (!isset($_GET['id'])) {
    header("Location: my-reservations.php");
    exit;
}

$db = new Database();
$pdo = $db->connect();

$reservationId = $_GET['id'];
$userId = $_SESSION['user_id'];

$sql = "SELECT * FROM reservations WHERE id = :id AND user_id = :user_id LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':id' => $reservationId,
    ':user_id' => $userId
]);

$reservation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reservation) {
    header("Location: my-reservations.php");
    exit;
}

$bicycle = new Bicycle($pdo);
$bike = $bicycle->findById($reservation['bicycle_id']);

if ($bike) {
    $bicycle->update($bike['id'], [
        'name' => $bike['name'],
        'type' => $bike['type'],
        'price_per_day' => $bike['price_per_day'],
        'status' => 'available'
    ]);
}

$reservationObj = new Reservation($pdo);
$reservationObj->delete($reservationId);

header("Location: my-reservations.php");
exit;