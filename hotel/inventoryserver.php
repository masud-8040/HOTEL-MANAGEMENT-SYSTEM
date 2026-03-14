<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? '';

if ($action === 'add') {

    $item_name = $_POST['item_name'];
    $category  = $_POST['category'];
    $quantity  = (int)$_POST['quantity'];
    $unit      = $_POST['unit'];

    $connection->query("
        INSERT INTO inventory (item_name, category, quantity, unit)
        VALUES ('$item_name', '$category', $quantity, '$unit')
    ");
}

if ($action === 'update') {

    $id        = $_POST['inventory_id'];
    $item_name = $_POST['item_name'];
    $category  = $_POST['category'];
    $quantity  = (int)$_POST['quantity'];
    $unit      = $_POST['unit'];

    $connection->query("
        UPDATE inventory SET
            item_name='$item_name',
            category='$category',
            quantity=$quantity,
            unit='$unit'
        WHERE inventory_id=$id
    ");
}

if ($action === 'delete') {

    $id = $_POST['inventory_id'];
    $connection->query("DELETE FROM inventory WHERE inventory_id=$id");
}

header("Location: inventory.php");
exit;
