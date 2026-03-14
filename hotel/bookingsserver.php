<?php
require_once __DIR__ . '/includes/db.php';

/* ================= SAFETY CHECK ================= */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: bookings.php");
    exit;
}

$action = $_POST['action'];

/* ================= ADD ================= */
if ($action === 'add') {

    $stmt = $connection->prepare(
        "INSERT INTO bookings 
        (guests_id, room_id, checkins_date, checkouts_date, booking_date)
        VALUES (?, ?, ?, ?, NOW())"
    );

    $stmt->bind_param(
        "iiss",
        $_POST['guests_id'],
        $_POST['room_id'],
        $_POST['checkins_date'],
        $_POST['checkouts_date']
    );

    $stmt->execute();
}

/* ================= UPDATE ================= */
if ($action === 'update') {

    if (empty($_POST['checking_id'])) {
        die('Missing booking ID');
    }

    $stmt = $connection->prepare(
        "UPDATE bookings
         SET guests_id=?, room_id=?, checkins_date=?, checkouts_date=?
         WHERE checking_id=?"
    );

    $stmt->bind_param(
        "iissi",
        $_POST['guests_id'],
        $_POST['room_id'],
        $_POST['checkins_date'],
        $_POST['checkouts_date'],
        $_POST['checking_id']
    );

    $stmt->execute();
}

/* ================= DELETE ================= */
if ($action === 'delete') {

    if (empty($_POST['checking_id'])) {
        die('Missing booking ID');
    }

    $stmt = $connection->prepare(
        "DELETE FROM bookings WHERE checking_id=?"
    );

    $stmt->bind_param("i", $_POST['checking_id']);
    $stmt->execute();
}

/* ================= REDIRECT ================= */
header("Location: bookings.php");
exit;
?>