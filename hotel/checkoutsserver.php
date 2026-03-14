<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkouts.php");
    exit;
}

$action = $_POST['action'] ?? '';

/* ======================
   ADD CHECKOUT
====================== */
if ($action === 'add') {

    $checkin_id   = (int)$_POST['checkin_id'];
    $checkout_date = $_POST['checkout_date'];

    // Insert checkout
    $stmt = $connection->prepare("
        INSERT INTO check_outs (checkin_id, checkout_date)
        VALUES (?, ?)
    ");
    $stmt->bind_param("is", $checkin_id, $checkout_date);
    $stmt->execute();

    // Free the room
    $connection->query("
        UPDATE rooms r
        JOIN check_ins ci ON r.room_id = ci.room_id
        SET r.status = 'available'
        WHERE ci.checkin_id = $checkin_id
    ");

    header("Location: checkouts.php");
    exit;
}

header("Location: checkouts.php");
