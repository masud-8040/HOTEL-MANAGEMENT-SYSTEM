<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? null;

if ($action === 'add') {
    $stmt = $connection->prepare("
        INSERT INTO check_ins (booking_id, room_id, check_in_date, created_at)
        VALUES (?,?,?,NOW())
    ");
    $stmt->bind_param("iis",
        $_POST['booking_id'],
        $_POST['room_id'],
        $_POST['check_in_date']
    );
    $stmt->execute();
}

if ($action === 'update') {
    $stmt = $connection->prepare("
        UPDATE check_ins
        SET booking_id=?, room_id=?, check_in_date=?
        WHERE check_in_id=?
    ");
    $stmt->bind_param("iisi",
        $_POST['booking_id'],
        $_POST['room_id'],
        $_POST['check_in_date'],
        $_POST['check_in_id']
    );
    $stmt->execute();
}

if ($action === 'delete') {
    $stmt = $connection->prepare("DELETE FROM check_ins WHERE check_in_id=?");
    $stmt->bind_param("i", $_POST['check_in_id']);
    $stmt->execute();
}

header("Location: checkins.php");
exit;
