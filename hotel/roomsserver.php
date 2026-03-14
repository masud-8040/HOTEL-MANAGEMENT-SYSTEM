<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? null;

if ($action === 'add') {

    $room_number  = $_POST['room_number'];
    $room_type_id = (int)$_POST['room_type_id'];

    $stmt = $connection->prepare(
        "INSERT INTO rooms (room_number, room_type_id) VALUES (?, ?)"
    );
    $stmt->bind_param("si", $room_number, $room_type_id);
    $stmt->execute();
}

if ($action === 'update') {

    $room_id     = (int)$_POST['room_id'];
    $room_number = $_POST['room_number'];
    $status      = $_POST['status'];

    $stmt = $connection->prepare(
        "UPDATE rooms SET room_number=?, status=? WHERE room_id=?"
    );
    $stmt->bind_param("ssi", $room_number, $status, $room_id);
    $stmt->execute();
}

if ($action === 'delete') {

    $room_id = (int)$_POST['room_id'];
    $connection->query("DELETE FROM rooms WHERE room_id = $room_id");
}

header("Location: rooms.php");
exit;
?>

