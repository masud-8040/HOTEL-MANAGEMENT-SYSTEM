<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: services.php");
    exit;
}

$action = $_POST['action'] ?? '';

/* ===== ADD ===== */
if ($action === 'add') {

    $name = trim($_POST['service_name']);
    $price = (float)$_POST['price'];
    $desc = trim($_POST['description']);
    $status = $_POST['status'];

    $stmt = $connection->prepare(
        "INSERT INTO services (service_name, service_fee, description, status)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("sdss", $name, $price, $desc, $status);
    $stmt->execute();

    header("Location: services.php");
    exit;
}

/* ===== UPDATE ===== */
if ($action === 'update') {

    $id = (int)$_POST['service_id'];
    $name = trim($_POST['service_name']);
    $price = (float)$_POST['price'];
    $desc = trim($_POST['description']);
    $status = $_POST['status'];

    $stmt = $connection->prepare(
        "UPDATE services
         SET service_name=?, price=?, description=?, status=?
         WHERE service_id=?"
    );
    $stmt->bind_param("sdssi", $name, $price, $desc, $status, $id);
    $stmt->execute();

    header("Location: services.php");
    exit;
}

/* ===== DELETE ===== */
if ($action === 'delete') {

    $id = (int)$_POST['service_id'];

    $stmt = $connection->prepare(
        "DELETE FROM services WHERE service_id=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: services.php");
    exit;
}

header("Location: services.php");
