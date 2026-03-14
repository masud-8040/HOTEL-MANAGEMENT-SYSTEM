<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? '';

if ($action === 'add') {

    $room_id    = $_POST['room_id'];
    $issue      = $_POST['issue'];
    $start_date = $_POST['start_date'];

    // insert maintenance
    $connection->query("
        INSERT INTO roommaintenance (room_id, issue_description, maintenance_date)
        VALUES ($room_id, '$issue', '$start_date')
    ");

    // mark room as maintenance
    $connection->query("
        UPDATE rooms SET status='maintenance'
        WHERE room_id=$room_id
    ");
}

if ($action === 'update') {

    $id        = $_POST['maintenance_id'];
    $status    = $_POST['status'];
    $end_date  = $_POST['end_date'];

    $connection->query("
        UPDATE room_maintenance SET
            status='$status',
            end_date=" . ($end_date ? "'$end_date'" : "NULL") . "
        WHERE maintenance_id=$id
    ");

    // if completed → free room
    if ($status === 'completed') {
        $connection->query("
            UPDATE rooms r
            JOIN room_maintenance rm ON r.room_id = rm.room_id
            SET r.status='available'
            WHERE rm.maintenance_id=$id
        ");
    }
}

if ($action === 'delete') {

    $id = $_POST['maintenance_id'];

    $connection->query("DELETE FROM room_maintenance WHERE maintenance_id=$id");
}

header("Location: roommaintenance.php");
exit;
