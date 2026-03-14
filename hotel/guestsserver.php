<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? null;

if($action === 'add'){
    $stmt = $connection->prepare("INSERT INTO guests (first_name,last_name,gender,phone,email,id_number,address,created_at) VALUES (?,?,?,?,?,?,?,NOW())");
    $stmt->bind_param(
        "sssssss",
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['gender'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['id_number'],
        $_POST['address']
    );
    $stmt->execute();
}

if($action === 'update'){
    $stmt = $connection->prepare("UPDATE guests SET first_name=?, last_name=?, gender=?, phone=?, email=?, id_number=?, address=? WHERE guest_id=?");
    $stmt->bind_param(
        "sssssssi",
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['gender'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['id_number'],
        $_POST['address'],
        $_POST['guest_id']
    );
    $stmt->execute();
}

if($action === 'delete'){
    $id = (int)$_POST['guest_id'];
    $connection->query("DELETE FROM guests WHERE guest_id = $id");
}

header("Location: guests.php");
exit;
?>