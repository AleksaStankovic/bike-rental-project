<?php

require_once 'config/database.php';
require_once 'classes/Bicycle.php';
require_once 'classes/Reservation.php';
require_once 'classes/Session.php';

Session::start();
Session::requireLogin();

if (!isset($_GET['id'])) {
    header("Location: bicycles.php");
    exit;
}

$db = new Database();
$pdo = $db->connect();

$bicycle = new Bicycle($pdo);
$reservation = new Reservation($pdo);

$bike = $bicycle->findById($_GET['id']);

if (!$bike || $bike['status'] !== 'available') {
    header("Location: bicycles.php");
    exit;
}

$reservation->create([
    'user_id' => $_SESSION['user_id'],
    'bicycle_id' => $bike['id'],
    'reservation_date' => date('Y-m-d')
]);

$bicycle->update($bike['id'], [
    'name' => $bike['name'],
    'type' => $bike['type'],
    'price_per_day' => $bike['price_per_day'],
    'status' => 'reserved'
]);

header("Location: my-reservations.php");
exit;