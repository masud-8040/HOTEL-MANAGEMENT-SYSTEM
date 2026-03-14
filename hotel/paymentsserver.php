<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: payments.php");
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'add') {

    $checking_id = (int)$_POST['checking_id'];
    $amount = (float)$_POST['amount'];
    $method = $_POST['payment_method'];
    $date = date('Y-m-d');

    $stmt = $connection->prepare("
        INSERT INTO payments (checking_id, amount, payment_method, payment_date)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("idss", $checking_id, $amount, $method, $date);
    $stmt->execute();

    header("Location: payments.php");
    exit;
}

header("Location: payments.php");
