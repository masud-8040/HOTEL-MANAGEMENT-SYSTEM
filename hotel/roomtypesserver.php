<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? '';

$type_name = trim($_POST['type_name'] ?? '');
$price_per_night = (float)($_POST['price_per_night'] ?? 0);
$description = trim($_POST['description'] ?? '');

if ($action === 'add') {
    $stmt = $connection->prepare(
        "INSERT INTO room_types (type_name, price_per_night, description)
         VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sds", $type_name, $price_per_night, $description);
    $stmt->execute();

    header("Location: roomtypes.php");
    exit;
}

if ($action === 'update') {
    $id = (int)$_POST['room_type_id'];

    $stmt = $connection->prepare(
        "UPDATE room_types
         SET type_name=?, price_per_night=?, description=?
         WHERE room_type_id=?"
    );
    $stmt->bind_param("sdsi", $type_name, $price_per_night, $description, $id);
    $stmt->execute();

    header("Location: roomtypes.php");
    exit;
}

if ($action === 'delete') {
    $id = (int)$_POST['room_type_id'];

    $stmt = $connection->prepare(
        "DELETE FROM room_types WHERE room_type_id=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: roomtypes.php");
    exit;
}
