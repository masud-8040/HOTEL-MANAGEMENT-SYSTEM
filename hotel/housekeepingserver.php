<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? '';

if ($action === 'add') {

    $room_id  = (int)($_POST['room_id'] ?? 0);
    $staff_id = (int)($_POST['staff_id'] ?? 0);
    $task     = $_POST['task'] ?? '';
    $notes    = $_POST['remarks'] ?? '';

    if ($room_id && $staff_id) {

        $connection->query("
            INSERT INTO housekeeping (room_id, staff_id, task, remarks)
            VALUES ($room_id, $staff_id, '$task', '$notes')
        ");
    }
}

if ($action === 'update') {

    $id       = (int)($_POST['housekeeping_id'] ?? 0);
    $staff_id = (int)($_POST['staff_id'] ?? 0);
    $task     = $_POST['task'] ?? '';
    $status   = $_POST['status'] ?? '';
    $notes    = $_POST['remarks'] ?? '';

    if ($id) {

        $connection->query("
            UPDATE housekeeping SET
                staff_id=$staff_id,
                task='$task',
                status='$status',
                remarks='$notes'
            WHERE housekeeping_id=$id
        ");
    }
}

if ($action === 'delete') {

    $id = (int)($_POST['housekeeping_id'] ?? 0);

    if ($id) {
        $connection->query("
            DELETE FROM housekeeping
            WHERE housekeeping_id=$id
        ");
    }
}

header("Location: housekeeping.php");
exit;