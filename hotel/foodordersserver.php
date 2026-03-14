<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? '';

if ($action === 'add') {

    $room_id  = (int)$_POST['room_id'];
    $item     = $_POST['item_name'];
    $qty      = (int)$_POST['quantity'];
    $price    = (float)$_POST['price'];
    $total_price = $qty * $price;

    $connection->query("
        INSERT INTO foodorders (room_id, item_name, quantity, total_price)
        VALUES ($room_id, '$item', $qty, $total_price)
    ");
}

if ($action === 'update') {

    $id     = (int)$_POST['food_order_id'];
    $item   = $_POST['item_name'];
    $qty    = (int)$_POST['quantity'];
    $price  = (float)$_POST['price'];
    $total_price = $qty * $price;
    $status = $_POST['status'];

    $connection->query("
        UPDATE foodorders SET
            item_name='$item',
            quantity=$qty,
            total_price=$total_price,
            status='$status'
        WHERE food_order_id=$id
    ");
}

if ($action === 'delete') {

    $id = (int)$_POST['food_order_id'];
    $connection->query("DELETE FROM foodorders WHERE food_order_id=$id");
}

header("Location: foodorders.php");
exit;
