<?php

require_once 'config/database.php';
require_once 'classes/Bicycle.php';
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
$bicycle->delete($_GET['id']);

header("Location: bicycles.php");
exit;